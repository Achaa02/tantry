<?php
// app/Http/Controllers/Admin/ReportController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReportController extends Controller
{
    /**
     * Display sales report.
     */
    public function sales(Request $request)
    {
        $period = $request->period ?? 'monthly';
        $dateRange = $this->getDateRange($period);

        // Sales overview
        $overview = $this->getSalesOverview($dateRange);

        // Daily sales trend
        $trend = $this->getSalesTrend($dateRange);

        // Top categories
        $topCategories = $this->getTopCategories($dateRange);

        // Payment methods distribution
        $paymentMethods = $this->getPaymentMethods($dateRange);

        return Inertia::render('Admin/Reports/Sales', [
            'overview' => $overview,
            'trend' => $trend,
            'topCategories' => $topCategories,
            'paymentMethods' => $paymentMethods,
            'period' => $period,
            'dateRange' => $dateRange,
        ]);
    }

    /**
     * Display menu performance report.
     */
    public function menu(Request $request)
    {
        $period = $request->period ?? 'monthly';
        $dateRange = $this->getDateRange($period);

        // Top selling menus
        $topMenus = $this->getTopMenus($dateRange);

        // Low stock menus
        $lowStock = Menu::where('stock', '<=', 5)
            ->where('is_available', true)
            ->orderBy('stock', 'asc')
            ->limit(20)
            ->get();

        // Menu categories distribution
        $categoryDistribution = $this->getCategoryDistribution();

        return Inertia::render('Admin/Reports/Menu', [
            'topMenus' => $topMenus,
            'lowStock' => $lowStock,
            'categoryDistribution' => $categoryDistribution,
            'period' => $period,
            'dateRange' => $dateRange,
        ]);
    }

    /**
     * Display customer report.
     */
    public function customers(Request $request)
    {
        $period = $request->period ?? 'monthly';
        $dateRange = $this->getDateRange($period);

        // Customer stats
        $stats = [
            'total' => Customer::count(),
            'new' => Customer::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count(),
            'active' => Customer::whereHas('orders', function ($q) use ($dateRange) {
                $q->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                  ->where('status', 'completed');
            })->count(),
        ];

        // Top customers
        $topCustomers = $this->getTopCustomers($dateRange);

        // Customer loyalty levels
        $loyaltyLevels = $this->getLoyaltyLevels();

        return Inertia::render('Admin/Reports/Customers', [
            'stats' => $stats,
            'topCustomers' => $topCustomers,
            'loyaltyLevels' => $loyaltyLevels,
            'period' => $period,
            'dateRange' => $dateRange,
        ]);
    }

    /**
     * Display delivery performance report.
     */
    public function delivery(Request $request)
    {
        $period = $request->period ?? 'monthly';
        $dateRange = $this->getDateRange($period);

        // Delivery stats
        $stats = $this->getDeliveryStats($dateRange);

        // Delivery times
        $deliveryTimes = $this->getDeliveryTimes($dateRange);

        // Driver performance
        $driverPerformance = $this->getDriverPerformance($dateRange);

        return Inertia::render('Admin/Reports/Delivery', [
            'stats' => $stats,
            'deliveryTimes' => $deliveryTimes,
            'driverPerformance' => $driverPerformance,
            'period' => $period,
            'dateRange' => $dateRange,
        ]);
    }

    /**
     * Export report to Excel.
     */
    public function export(Request $request)
    {
        $type = $request->type ?? 'sales';
        $format = $request->format ?? 'excel';

        // Generate export based on type
        // return Excel::download(new ReportExport($type, $request->all()), "report.{$format}");

        return back()->with('success', 'Laporan berhasil diunduh!');
    }

    // ============================================================
    // PRIVATE HELPER METHODS
    // ============================================================

    private function getDateRange($period)
    {
        $end = Carbon::now()->endOfDay();
        
        switch ($period) {
            case 'daily':
                $start = Carbon::today()->startOfDay();
                break;
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                break;
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                break;
            case 'yearly':
                $start = Carbon::now()->startOfYear();
                break;
            default:
                $start = Carbon::now()->startOfMonth();
        }

        return ['start' => $start, 'end' => $end];
    }

    private function getSalesOverview($dateRange)
    {
        $orders = Order::whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

        return [
            'total_revenue' => $orders->where('status', 'completed')->sum('total'),
            'total_orders' => $orders->count(),
            'completed_orders' => $orders->where('status', 'completed')->count(),
            'cancelled_orders' => $orders->where('status', 'cancelled')->count(),
            'average_order_value' => $orders->where('status', 'completed')->avg('total') ?? 0,
        ];
    }

    private function getSalesTrend($dateRange)
    {
        $days = $dateRange['start']->diffInDays($dateRange['end']) + 1;
        
        return collect(range(0, min($days - 1, 30)))->map(function ($i) use ($dateRange) {
            $date = $dateRange['end']->copy()->subDays($i);
            return [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('d M'),
                'revenue' => Order::whereDate('created_at', $date)
                    ->where('status', 'completed')
                    ->sum('total'),
                'orders' => Order::whereDate('created_at', $date)->count(),
            ];
        })->reverse()->values();
    }

    private function getTopCategories($dateRange)
    {
        return DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$dateRange['start'], $dateRange['end']])
            ->where('orders.status', 'completed')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->limit(5)
            ->get();
    }

    private function getPaymentMethods($dateRange)
    {
        return Payment::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->where('status', 'success')
            ->select('method', DB::raw('count(*) as total'), DB::raw('sum(amount) as total_amount'))
            ->groupBy('method')
            ->get();
    }

    private function getTopMenus($dateRange)
    {
        return DB::table('order_items')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$dateRange['start'], $dateRange['end']])
            ->where('orders.status', 'completed')
            ->select(
                'menus.id',
                'menus.name',
                'menus.image',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->groupBy('menus.id', 'menus.name', 'menus.image')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();
    }

    private function getCategoryDistribution()
    {
        return DB::table('menus')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('count(*) as total'))
            ->where('menus.is_available', true)
            ->groupBy('categories.name')
            ->get();
    }

    private function getTopCustomers($dateRange)
    {
        return Customer::with('user')
            ->whereHas('orders', function ($q) use ($dateRange) {
                $q->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                  ->where('status', 'completed');
            })
            ->withCount(['orders' => function ($q) use ($dateRange) {
                $q->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                  ->where('status', 'completed');
            }])
            ->withSum(['orders' => function ($q) use ($dateRange) {
                $q->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                  ->where('status', 'completed');
            }], 'total')
            ->orderBy('orders_sum_total', 'desc')
            ->limit(10)
            ->get();
    }

    private function getLoyaltyLevels()
    {
        $levels = ['Platinum', 'Gold', 'Silver', 'Bronze', 'Regular'];
        $result = [];

        foreach ($levels as $level) {
            $result[] = [
                'level' => $level,
                'count' => Customer::where('loyalty_points', '>=', $this->getLevelMinPoints($level))->count(),
            ];
        }

        return $result;
    }

    private function getLevelMinPoints($level)
    {
        return match ($level) {
            'Platinum' => 1000,
            'Gold' => 500,
            'Silver' => 200,
            'Bronze' => 50,
            default => 0,
        };
    }

    private function getDeliveryStats($dateRange)
    {
        $deliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$dateRange['start'], $dateRange['end']]);

        return [
            'total' => $deliveries->count(),
            'completed' => $deliveries->where('deliveries.status', 'delivered')->count(),
            'cancelled' => $deliveries->where('deliveries.status', 'failed')->count(),
            'avg_rating' => $deliveries->whereNotNull('rating')->avg('rating') ?? 0,
        ];
    }

    private function getDeliveryTimes($dateRange)
    {
        return DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$dateRange['start'], $dateRange['end']])
            ->where('deliveries.status', 'delivered')
            ->select(
                DB::raw('AVG(TIMESTAMPDIFF(MINUTE, orders.created_at, deliveries.actual_arrival)) as avg_time'),
                DB::raw('MIN(TIMESTAMPDIFF(MINUTE, orders.created_at, deliveries.actual_arrival)) as min_time'),
                DB::raw('MAX(TIMESTAMPDIFF(MINUTE, orders.created_at, deliveries.actual_arrival)) as max_time')
            )
            ->first();
    }

    private function getDriverPerformance($dateRange)
    {
        return DB::table('deliveries')
            ->join('users', 'deliveries.driver_id', '=', 'users.id')
            ->whereBetween('deliveries.created_at', [$dateRange['start'], $dateRange['end']])
            ->select(
                'users.id',
                'users.full_name as driver_name',
                DB::raw('COUNT(*) as total_deliveries'),
                DB::raw('SUM(CASE WHEN deliveries.status = "delivered" THEN 1 ELSE 0 END) as completed'),
                DB::raw('AVG(deliveries.rating) as avg_rating')
            )
            ->groupBy('users.id', 'users.full_name')
            ->orderBy('completed', 'desc')
            ->limit(10)
            ->get();
    }
}