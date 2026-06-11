<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\DokuService;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function __construct(protected DokuService $doku) {}

    // 🔹 HALAMAN BELI
    public function buy()
    {
        return view('tickets.buy');
    }

    // 🔹 STORE ORDER
    public function store(Request $request)
    {
        $booking = $request->input('booking');
        $customer = $request->input('customer');

        // Cek apakah order dengan data sama sudah ada dan masih pending
        $existing = Order::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->where('tanggal_kunjungan', $booking['date'])
            ->where('total_bayar', $booking['total'])
            ->where('created_at', '>=', now()->subMinutes(30))
            ->first();

        if ($existing && $existing->gateway_checkout_url) {
            return response()->json([
                'payment_url' => $existing->gateway_checkout_url,
                'order_id' => $existing->id,
            ]);
        }

        $items = collect($booking['items'] ?? []);
        $jumlahTiket = (int) $items->sum(fn ($item) => (int) ($item['quantity'] ?? $item['qty'] ?? 1));
        if ($jumlahTiket <= 0) {
            $jumlahTiket = $items->count();
        }

        $order = Order::create([
            'order_code' => Order::generateOrderCode(),
            'user_id' => Auth::id(),
            'nama_pemesan' => $customer['name'],
            'email' => $customer['email'],
            'no_telepon' => $customer['phone'],
            'kota_asal' => $customer['city'],
            'sesi' => $booking['session'],
            'items' => $booking['items'],
            'tanggal_kunjungan' => $booking['date'],
            'jumlah_tiket' => $jumlahTiket,
            'jumlah_tiket_gratis' => 0,
            'total_tiket' => $jumlahTiket,
            'harga_per_tiket' => $booking['items'][0]['price'] ?? 0,
            'total_bayar' => $booking['total'],
            'status' => 'pending',
            'payment_gateway' => 'doku',
            'payment_status' => 'pending',
        ]);

        try {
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
                'order_id' => $order->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    // 🔹 PAYMENT PAGE
    public function payment(Order $order)
    {
        return view('tickets.payment', compact('order'));
    }

    public function resumePayment(Order $order)
    {
        if (!Auth::check() || (int) $order->user_id !== (int) Auth::id()) {
            abort(403);
        }

        if ($order->payment_gateway !== 'doku') {
            return redirect()
                ->route('tickets.success.query', ['order_id' => $order->order_code])
                ->with('error', 'Order ini bukan pembayaran DOKU.');
        }

        if ($order->status === 'pending') {
            $this->doku->refreshOrderStatus($order);
            $order->refresh();
        }

        if ($order->status === 'paid') {
            return redirect()
                ->route('tickets.success.query', ['order_id' => $order->order_code])
                ->with('success', 'Pembayaran sudah berhasil.');
        }

        if (in_array($order->status, ['expired', 'cancelled'], true)) {
            return redirect()
                ->route('tickets.buy')
                ->with('error', 'Order sudah tidak bisa dibayar ulang. Silakan buat order baru.');
        }

        if (!$order->gateway_checkout_url) {
            try {
                $checkout = $this->doku->createCheckout($order);

                $order->update([
                    'payment_type' => $checkout['payment_type'],
                    'payment_status' => 'pending',
                    'gateway_reference' => $checkout['request_id'],
                    'gateway_checkout_url' => $checkout['checkout_url'],
                    'gateway_payload' => $checkout['response'],
                ]);
            } catch (\Throwable $e) {
                return redirect()
                    ->route('tickets.success.query', ['order_id' => $order->order_code])
                    ->with('error', 'Gagal membuat ulang link pembayaran. Coba lagi sebentar.');
            }
        }

        return redirect()->away($order->gateway_checkout_url);
    }
    

    // 🔹 SUCCESS
    public function success(Request $request)
    {
        // Support both /tiket/sukses/{order} dan ?order_id=xxx
        $orderCode = $request->order_id ?? $request->route('order');

        $order = Order::where('order_code', $orderCode)
            ->orWhere('id', $orderCode)
            ->firstOrFail();

        if ($order->payment_gateway === 'doku' && $order->status === 'pending') {
            $this->doku->refreshOrderStatus($order);
            $order->refresh();
        }

        return view('tickets.success', compact('order'));
    }
}
