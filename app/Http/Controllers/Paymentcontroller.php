<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\DokuService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\ETicketMail;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller

{
    public function __construct(protected DokuService $doku) {}

    public function createCheckout(Request $request)
    {
        $data = $request->validate([
            'customer.name'   => 'required|string',
            'customer.email'  => 'required|email',
            'customer.phone'  => 'required|string',
            'customer.city'   => 'nullable|string',
            'booking.date'    => 'required|string',
            'booking.session' => 'required|string',
            'booking.items'   => 'required|array|min:1',
            'booking.total'   => 'required|integer|min:1',
        ]);

        $items = collect($data['booking']['items'] ?? []);
        $jumlahTiket = (int) $items->sum(fn ($item) => (int) ($item['quantity'] ?? $item['qty'] ?? 1));
        if ($jumlahTiket <= 0) {
            $jumlahTiket = $items->count();
        }

        // Buat order baru di DB
        $order = Order::create([
            'order_code'    => 'SAU-' . strtoupper(Str::random(8)),
            'nama_pemesan'  => $data['customer']['name'],
            'email'         => $data['customer']['email'],
            'no_telepon'    => $data['customer']['phone'],
            'kota_asal'     => $data['customer']['city'] ?? null,
            'tanggal_kunjungan' => $data['booking']['date'],
            'jumlah_tiket'      => $jumlahTiket,
            'total_tiket'       => $jumlahTiket,
            'harga_per_tiket'   => 0,
            'sesi'          => $data['booking']['session'],
            'items'         => json_encode($data['booking']['items']),
            'total_bayar'   => $data['booking']['total'],
            'status'        => 'pending',
            'payment_gateway' => 'doku',
            'payment_status' => 'pending',
            'user_id'       => auth()->id() ?? null,
        ]);

        $checkout = $this->doku->createCheckout($order);

        $order->update([
            'payment_gateway' => 'doku',
            'payment_type' => $checkout['payment_type'],
            'payment_status' => 'pending',
            'gateway_reference' => $checkout['request_id'],
            'gateway_checkout_url' => $checkout['checkout_url'],
            'gateway_payload' => $checkout['response'],
            'snap_token' => null,
        ]);

        return response()->json([
            'payment_url' => $checkout['checkout_url'],
            'order_id'   => $order->order_code,
        ]);
    }

    public function notification(Request $request)
    {
        if ($request->isMethod('get')) {
            return response()->json([
                'status' => 'ok',
                'message' => 'DOKU notification endpoint is reachable.',
            ]);
        }

        $rawBody = $request->getContent();
        if (trim($rawBody) === '') {
            // Some dashboard URL checks may call endpoint without body/signature.
            return response()->json([
                'status' => 'ok',
                'message' => 'Empty payload ignored.',
            ]);
        }

        $headers = $request->headers->allPreserveCaseWithoutCookies();
        $hasSignatureHeaders = $request->headers->has('Client-Id')
            && $request->headers->has('Request-Id')
            && $request->headers->has('Request-Timestamp')
            && $request->headers->has('Signature');

        if (!$hasSignatureHeaders) {
            // Allow dashboard URL validation pings that may send body without signature.
            return response()->json([
                'status' => 'ok',
                'message' => 'Missing signature headers, payload ignored.',
            ]);
        }

        $isValid = $this->doku->verifyNotificationSignature(
            headers: $headers,
            rawBody: $rawBody,
            path: '/' . ltrim($request->path(), '/'),
        );

        if (!$isValid) {
            return response()->json([
                'message' => 'Invalid signature.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $payload = $request->json()->all();
        $orderCode = data_get($payload, 'order.invoice_number');
        $transactionStatus = strtoupper((string) data_get($payload, 'transaction.status', ''));

        if (!$orderCode) {
            return response()->json([
                'status' => 'ok',
                'message' => 'Payload ignored (missing invoice_number).',
            ]);
        }

        $order = Order::where('order_code', $orderCode)->firstOrFail();

        $newStatus = $this->doku->mapTransactionStatusToOrderStatus($transactionStatus);

        $alreadyPaid = $order->status === 'paid';

        $order->update([
            'status' => $newStatus,
            'payment_gateway' => 'doku',
            'payment_type' => data_get($payload, 'channel.id') ?? $order->payment_type,
            'payment_status' => strtolower($transactionStatus),
            'gateway_reference' => data_get($payload, 'transaction.original_request_id') ?? $order->gateway_reference,
            'gateway_payload' => $payload,
            'paid_at' => $newStatus === 'paid' ? now() : $order->paid_at,
        ]);

        if (!$alreadyPaid && $newStatus === 'paid' && $order->email) {
            Mail::to($order->email)->send(new ETicketMail($order));
        }

        return response()->json(['status' => 'ok']);
    }

    public function success(Request $request)
    {
        // Kita ambil order berdasarkan order_id yang dikirim di URL nanti
        $order = Order::where('order_code', $request->order_id)->firstOrFail();
        return view('tickets.success', compact('order'));
    }
}
