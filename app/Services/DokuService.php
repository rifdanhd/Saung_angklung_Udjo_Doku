<?php

namespace App\Services;

use App\Mail\ETicketMail;
use App\Models\Order;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class DokuService
{
    protected string $baseUrl;

    protected string $clientId;

    protected string $secretKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.doku.base_url'), '/');
        $this->clientId = trim((string) config('services.doku.client_id'));
        $this->secretKey = trim((string) config('services.doku.secret_key'));
    }

    public function createCheckout(Order $order): array
    {
        $path = '/checkout/v1/payment';

        $payload = [
            'order' => [
                'amount' => (int) $order->total_bayar,
                'invoice_number' => $order->order_code,
                'currency' => 'IDR',
                'callback_url' => route('tickets.success.query', ['order_id' => $order->order_code]),
                'callback_url_result' => route('tickets.success.query', ['order_id' => $order->order_code]),
                'callback_url_cancel' => route('tickets.buy'),
                'auto_redirect' => true,
            ],
            'payment' => [
                'payment_due_date' => (int) config('services.doku.payment_due_date', 60),
            ],
            'customer' => [
                'name' => $order->nama_pemesan,
                'email' => $order->email,
                'phone' => $this->normalizePhoneNumber($order->no_telepon),
            ],
            'additional_info' => [
                'override_notification_url' => route('payment.notification'),
            ],
        ];

        $paymentMethodTypes = $this->resolvePaymentMethodTypes();
        if (!empty($paymentMethodTypes)) {
            $payload['payment']['payment_method_types'] = $paymentMethodTypes;
        }

        try {
            $result = $this->sendCheckoutRequest($path, $payload);
        } catch (RequestException $exception) {
            // If forced methods are inactive in merchant account, fallback to default active channels.
            if (empty($paymentMethodTypes) || !$this->isInactivePaymentChannelError($exception)) {
                throw $exception;
            }

            unset($payload['payment']['payment_method_types']);
            $result = $this->sendCheckoutRequest($path, $payload);
        }

        $response = $result['response'];

        return [
            'request_id' => $result['request_id'],
            'checkout_url' => data_get($response, 'response.payment.url'),
            'payment_type' => data_get($response, 'response.payment.payment_method_types.0'),
            'response' => $response,
        ];
    }

    public function checkStatus(string $invoiceNumberOrRequestId): array
    {
        $identifier = rawurlencode(trim($invoiceNumberOrRequestId));
        $path = "/orders/v1/status/{$identifier}";
        $requestId = (string) Str::uuid();
        $timestamp = now('UTC')->format('Y-m-d\TH:i:s\Z');

        $signature = $this->generateGetSignature(
            path: $path,
            requestId: $requestId,
            timestamp: $timestamp,
        );

        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->withHeaders([
                'Client-Id' => $this->clientId,
                'Request-Id' => $requestId,
                'Request-Timestamp' => $timestamp,
                'Signature' => $signature,
            ])
            ->get($path)
            ->throw()
            ->json();
    }

    public function refreshOrderStatus(Order $order): ?array
    {
        if (($order->payment_gateway ?? null) !== 'doku') {
            return null;
        }

        try {
            $response = $this->checkStatus((string) $order->order_code);
        } catch (Throwable) {
            return null;
        }

        $transactionStatus = strtoupper((string) data_get($response, 'transaction.status', ''));
        if ($transactionStatus === '') {
            return null;
        }

        $newStatus = $this->mapTransactionStatusToOrderStatus($transactionStatus);
        $wasPaid = $order->status === 'paid';

        $order->fill([
            'status' => $newStatus,
            'payment_gateway' => 'doku',
            'payment_type' => data_get($response, 'channel.id') ?? $order->payment_type,
            'payment_status' => strtolower($transactionStatus),
            'gateway_reference' => data_get($response, 'transaction.original_request_id') ?? $order->gateway_reference,
            'gateway_payload' => $response,
        ]);

        if ($newStatus === 'paid' && !$order->paid_at) {
            $order->paid_at = now();
        }

        $changed = $order->isDirty();
        if ($changed) {
            $order->save();
        }

        if (!$wasPaid && $newStatus === 'paid' && $order->email) {
            try {
                Mail::to($order->email)->send(new ETicketMail($order));
            } catch (Throwable $e) {
                Log::warning('Failed to send e-ticket email after DOKU status refresh.', [
                    'order_code' => $order->order_code,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return [
            'changed' => $changed,
            'became_paid' => (!$wasPaid && $newStatus === 'paid'),
            'status' => $newStatus,
            'transaction_status' => $transactionStatus,
        ];
    }

    public function mapTransactionStatusToOrderStatus(string $transactionStatus): string
    {
        return match (strtoupper($transactionStatus)) {
            'SUCCESS' => 'paid',
            'FAILED', 'REFUNDED' => 'cancelled',
            'EXPIRED', 'TIMEOUT' => 'expired',
            default => 'pending',
        };
    }

    public function verifyNotificationSignature(array $headers, string $rawBody, string $path): bool
    {
        $clientId = $headers['Client-Id'] ?? $headers['client-id'] ?? null;
        $requestId = $headers['Request-Id'] ?? $headers['request-id'] ?? null;
        $timestamp = $headers['Request-Timestamp'] ?? $headers['request-timestamp'] ?? null;
        $signature = $headers['Signature'] ?? $headers['signature'] ?? null;

        if (!$clientId || !$requestId || !$timestamp || !$signature) {
            return false;
        }

        $digest = base64_encode(hash('sha256', $rawBody, true));
        $rawSignature = "Client-Id:{$clientId}\nRequest-Id:{$requestId}\nRequest-Timestamp:{$timestamp}\nRequest-Target:{$path}\nDigest:{$digest}";
        $expected = 'HMACSHA256=' . base64_encode(hash_hmac('sha256', $rawSignature, $this->secretKey, true));

        return hash_equals($expected, $signature);
    }

    protected function generateSignature(string $jsonBody, string $path, string $requestId, string $timestamp): string
    {
        $digest = base64_encode(hash('sha256', $jsonBody, true));

        $rawSignature = "Client-Id:{$this->clientId}\nRequest-Id:{$requestId}\nRequest-Timestamp:{$timestamp}\nRequest-Target:{$path}\nDigest:{$digest}";

        return 'HMACSHA256=' . base64_encode(hash_hmac('sha256', $rawSignature, $this->secretKey, true));
    }

    protected function generateGetSignature(string $path, string $requestId, string $timestamp): string
    {
        $rawSignature = "Client-Id:{$this->clientId}\nRequest-Id:{$requestId}\nRequest-Timestamp:{$timestamp}\nRequest-Target:{$path}";

        return 'HMACSHA256=' . base64_encode(hash_hmac('sha256', $rawSignature, $this->secretKey, true));
    }

    protected function sendCheckoutRequest(string $path, array $payload): array
    {
        $requestId = (string) Str::uuid();
        $timestamp = now('UTC')->format('Y-m-d\TH:i:s\Z');

        // Signature must be generated from the exact same JSON bytes
        // that are sent to DOKU to avoid invalid_header_signature.
        $jsonBody = json_encode($payload);
        if ($jsonBody === false) {
            throw new \RuntimeException('Failed to encode DOKU payload JSON.');
        }

        $signature = $this->generateSignature(
            jsonBody: $jsonBody,
            path: $path,
            requestId: $requestId,
            timestamp: $timestamp,
        );

        $response = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->withBody($jsonBody, 'application/json')
            ->withHeaders([
                'Client-Id' => $this->clientId,
                'Request-Id' => $requestId,
                'Request-Timestamp' => $timestamp,
                'Signature' => $signature,
            ])
            ->post($path)
            ->throw()
            ->json();

        return [
            'request_id' => $requestId,
            'response' => $response,
        ];
    }

    protected function isInactivePaymentChannelError(RequestException $exception): bool
    {
        $message = data_get($exception->response?->json(), 'message');

        if (is_array($message)) {
            $message = implode(' ', $message);
        }

        return str_contains(strtoupper((string) $message), 'PAYMENT CHANNEL IS INACTIVE');
    }

    protected function resolvePaymentMethodTypes(): array
    {
        $raw = (string) config('services.doku.payment_method_types', '');
        if ($raw === '') {
            return [];
        }

        return array_values(array_filter(array_map(function (string $method) {
            return strtoupper(trim($method));
        }, explode(',', $raw))));
    }

    protected function normalizePhoneNumber(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (!$digits) {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        return '62' . ltrim($digits, '0');
    }
}
