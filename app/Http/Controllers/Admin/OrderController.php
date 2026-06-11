<?php

namespace App\Http\Controllers\Admin;

use App\Mail\ETicketMail;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DokuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function __construct(protected DokuService $doku) {}

    public function index(Request $request)
    {
        $this->syncRecentPendingDokuOrders();

        $query = Order::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pemesan', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('order_code', 'like', '%' . $request->search . '%');
            });
        }

        $stats = [
            'total'     => Order::count(),
            'paid'      => Order::where('status', 'paid')->count(),
            'pending'   => Order::where('status', 'pending')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'revenue'   => Order::where('status', 'paid')->sum('total_bayar'),
        ];

        $orders = $query->paginate(20);
        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        if ($order->payment_gateway === 'doku' && $order->status === 'pending') {
            $this->doku->refreshOrderStatus($order);
            $order->refresh();
        }

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,paid,cancelled,expired']);
        $wasPaid = $order->status === 'paid';
        $order->update(['status' => $request->status]);

        if (!$wasPaid && $request->status === 'paid' && $order->email) {
            Mail::to($order->email)->send(new ETicketMail($order));
        }

        return back()->with('success', 'Status order berhasil diupdate!');
    }

    protected function syncRecentPendingDokuOrders(): void
    {
        $pendingOrders = Order::query()
            ->where('payment_gateway', 'doku')
            ->where('status', 'pending')
            ->where('created_at', '<=', now()->subMinute())
            ->latest()
            ->limit(12)
            ->get();

        foreach ($pendingOrders as $order) {
            $this->doku->refreshOrderStatus($order);
        }
    }
}
