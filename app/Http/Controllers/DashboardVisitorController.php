<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\DokuService;
use Illuminate\Support\Facades\Auth;

class DashboardVisitorController extends Controller
{
    public function __construct(protected DokuService $doku) {}

    public function index()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
                       ->latest()
                       ->get();

        // Sync beberapa order pending terbaru agar status di riwayat cepat ter-update
        $orders->where('payment_gateway', 'doku')
            ->where('status', 'pending')
            ->take(8)
            ->each(function (Order $order) {
                $this->doku->refreshOrderStatus($order);
            });

        // Ambil ulang setelah sinkronisasi supaya data yang tampil sudah final terbaru
        $orders = Order::where('user_id', $user->id)
            ->latest()
            ->get();

        $totalBookings    = $orders->count();
        $paidBookings     = $orders->where('status', 'paid')->count();
        $upcomingBookings = $orders->where('status', 'paid')
                                   ->where('tanggal_kunjungan', '>=', now())
                                   ->count();

        return view('dashboard', [
            'bookings'         => $orders,
            'totalBookings'    => $totalBookings,
            'paidBookings'     => $paidBookings,
            'upcomingBookings' => $upcomingBookings,
        ]);
    }
}
