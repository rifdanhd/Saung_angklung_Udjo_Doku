<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Order;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\CarbonPeriod;        // ✅ correct
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $adminUsers = User::where('role', 'admin')->count();
        $visitorUsers = User::where(function ($query) {
            $query->whereNull('role')
                ->orWhere('role', 'visitor');
        })->count();

        $stats = [
            'total_orders'         => Order::count(),
            'paid_orders'          => Order::where('status', 'paid')->count(),
            'pending_orders'       => Order::where('status', 'pending')->count(),
            'total_revenue'        => Order::where('status', 'paid')->sum('total_bayar'),
            'today_revenue'        => Order::where('status', 'paid')
                ->where(function ($query) {
                    $query->whereDate('paid_at', today())
                        ->orWhere(function ($subQuery) {
                            $subQuery->whereNull('paid_at')
                                ->whereDate('updated_at', today());
                        });
                })
                ->sum('total_bayar'),
            'products'             => Product::count(),
            'articles'             => Article::count(),
            'total_users'          => User::count(),
            'admin_users'          => $adminUsers,
            'visitor_users'        => $visitorUsers,
            'pending_testimonials' => Testimonial::where('is_approved', false)->count(),
        ];

        $startDate = now()->subDays(13)->startOfDay();
        $endDate = now()->endOfDay();

        $dailyOrderRows = Order::query()
            ->selectRaw('DATE(created_at) as order_date')
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_orders")
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN total_bayar ELSE 0 END) as total_revenue")
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('order_date')
            ->orderBy('order_date')
            ->get();

        $dailyOrderMap = $dailyOrderRows->keyBy('order_date');
        $period = CarbonPeriod::create($startDate, '1 day', $endDate);

        $chartLabels = [];
        $chartOrders = [];
        $chartPaid = [];
        $chartRevenue = [];

        foreach ($period as $date) {
            $key = $date->toDateString();
            $row = $dailyOrderMap->get($key);

            $chartLabels[] = Carbon::parse($key)->format('d M');
            $chartOrders[] = (int) ($row->total_orders ?? 0);
            $chartPaid[] = (int) ($row->paid_orders ?? 0);
            $chartRevenue[] = (int) ($row->total_revenue ?? 0);
        }

        $recentOrders = Order::latest()->take(8)->get();

        $pendingTestimonials = Testimonial::where('is_approved', false)
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'chartLabels',
            'chartOrders',
            'chartPaid',
            'chartRevenue',
            'recentOrders',
            'pendingTestimonials'
        ));
    }
}
