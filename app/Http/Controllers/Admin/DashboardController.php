<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();

        // ==========================================
        // STATISTICS
        // ==========================================
        $stats = [
            'total_orders' => Order::whereDate('created_at', $today)->count(),
            'total_revenue' => Order::whereDate('created_at', $today)
                ->where('status', 'completed')
                ->sum('total'),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_menus' => Menu::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_reservations' => Reservation::whereDate('date', $today)->count(),
            'low_stock_menus' => Menu::where('stock', '<=', 5)->where('is_available', true)->count(),
        ];

        // ==========================================
        // SALES CHART (Last 7 days)
        // ==========================================
        $salesData = $this->getSalesChartData();

        // ==========================================
        // TOP SELLING MENUS
        // ==========================================
        $topMenus = $this->getTopMenus();

        // ==========================================
        // RECENT ORDERS
        // ==========================================
        $recentOrders = Order::with(['customer.user'])
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer?->user?->full_name ?? 'Guest',
                    'total' => $order->total,
                    'status' => $order->status,
                    'status_label' => $order->status_label,
                    'created_at' => $order->created_at->diffForHumans(),
                ];
            });

        // ==========================================
        // ORDER STATUS DISTRIBUTION
        // ==========================================
        $orderStatus = $this->getOrderStatusDistribution();

        // ==========================================
        // WEEKLY COMPARISON
        // ==========================================
        $weeklyComparison = $this->getWeeklyComparison();

        return Inertia::render('Admin/Dashboard/Index', [
            'stats' => $stats,
            'salesData' => $salesData,
            'topMenus' => $topMenus,
            'recentOrders' => $recentOrders,
            'orderStatus' => $orderStatus,
            'weeklyComparison' => $weeklyComparison,
        ]);
    }

    private function getSalesChartData()
    {
        $dates = collect(range(6, 0))->map(function ($i) {
            return Carbon::today()->subDays($i);
        });

        return $dates->map(function ($date) {
            return [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('d M'),
                'revenue' => Order::whereDate('created_at', $date)
                    ->where('status', 'completed')
                    ->sum('total'),
                'orders' => Order::whereDate('created_at', $date)->count(),
            ];
        });
    }

    private function getTopMenus()
    {
        return DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->select(
                'menus.id',
                'menus.name',
                'menus.image',
                'menus.price',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->whereMonth('order_items.created_at', now()->month)
            ->groupBy('menus.id', 'menus.name', 'menus.image', 'menus.price')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'image' => $item->image ? asset('storage/' . $item->image) : null,
                    'price' => $item->price,
                    'total_sold' => $item->total_sold,
                    'total_revenue' => $item->total_revenue,
                ];
            });
    }

    private function getOrderStatusDistribution()
    {
        return Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                $colors = [
                    'pending' => 'yellow',
                    'confirmed' => 'blue',
                    'preparing' => 'purple',
                    'ready' => 'indigo',
                    'delivering' => 'orange',
                    'completed' => 'green',
                    'cancelled' => 'red',
                ];
                
                $labels = [
                    'pending' => 'Menunggu',
                    'confirmed' => 'Dikonfirmasi',
                    'preparing' => 'Dimasak',
                    'ready' => 'Siap',
                    'delivering' => 'Diantar',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];

                return [
                    'status' => $item->status,
                    'label' => $labels[$item->status] ?? $item->status,
                    'total' => $item->total,
                    'color' => $colors[$item->status] ?? 'gray',
                    'percentage' => $this->calculatePercentage($item->total, Order::count()),
                ];
            });
    }

    private function getWeeklyComparison()
    {
        $thisWeek = Order::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->where('status', 'completed')->sum('total');

        $lastWeek = Order::whereBetween('created_at', [
            Carbon::now()->subWeek()->startOfWeek(),
            Carbon::now()->subWeek()->endOfWeek()
        ])->where('status', 'completed')->sum('total');

        $percentage = $lastWeek > 0 
            ? round((($thisWeek - $lastWeek) / $lastWeek) * 100, 1)
            : 0;

        return [
            'this_week' => $thisWeek,
            'last_week' => $lastWeek,
            'percentage' => $percentage,
            'trend' => $percentage >= 0 ? 'up' : 'down',
        ];
    }

    private function calculatePercentage($value, $total)
    {
        if ($total == 0) return 0;
        return round(($value / $total) * 100, 1);
    }
}