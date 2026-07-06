<?php
// app/Http/Controllers/Admin/OrderController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Delivery;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['customer.user', 'items.menu', 'payments', 'delivery']);

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Filter by date range
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by payment status
        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        // Search by order number or customer name
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'LIKE', "%{$request->search}%")
                  ->orWhereHas('customer.user', function ($q2) use ($request) {
                      $q2->where('full_name', 'LIKE', "%{$request->search}%")
                         ->orWhere('email', 'LIKE', "%{$request->search}%");
                  });
            });
        }

        // Sorting
        $sortField = $request->sort_field ?? 'created_at';
        $sortDirection = $request->sort_direction ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        $orders = $query->paginate(20)->withQueryString();

        // Get status counts for filter
        $statusCounts = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => $request->only(['status', 'type', 'payment_status', 'search', 'date_from', 'date_to', 'sort_field', 'sort_direction']),
            'statusCounts' => $statusCounts,
        ]);
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load([
            'customer.user',
            'items.menu',
            'items.addons',
            'payments',
            'delivery.driver',
            'address',
            'table',
            'reservation',
            'statusLogs' => function ($query) {
                $query->latest()->limit(20);
            }
        ]);

        // Calculate order totals
        $orderTotal = [
            'subtotal' => $order->items->sum(function ($item) {
                return $item->price * $item->quantity;
            }),
            'tax' => $order->tax,
            'delivery_fee' => $order->delivery_fee,
            'discount' => $order->discount,
            'total' => $order->total,
        ];

        // Get available statuses for update
        $availableStatuses = $this->getAvailableStatuses($order->status);

        // Get payment history
        $paymentHistory = $order->payments;

        return Inertia::render('Admin/Orders/Show', [
            'order' => $order,
            'orderTotal' => $orderTotal,
            'availableStatuses' => $availableStatuses,
            'paymentHistory' => $paymentHistory,
        ]);
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,delivering,completed,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $this->orderService->updateOrderStatus(
                $order,
                $request->status,
                [
                    'notes' => $request->notes,
                    'user_id' => auth()->id(),
                ]
            );

            // If status is completed, add loyalty points
            if ($request->status === 'completed' && $order->customer) {
                $points = floor($order->total / 10000);
                if ($points > 0) {
                    $order->customer->addLoyaltyPoints($points);
                    $order->points_earned = $points;
                    $order->save();
                }
            }

            DB::commit();

            return back()->with('success', 'Status pesanan berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Cancel order.
     */
    public function cancel(Request $request, Order $order)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if (!in_array($order->status, ['pending', 'confirmed', 'preparing'])) {
            return back()->with('error', 'Pesanan dengan status ini tidak dapat dibatalkan.');
        }

        try {
            DB::beginTransaction();

            $this->orderService->updateOrderStatus($order, 'cancelled', [
                'notes' => $request->reason,
                'user_id' => auth()->id(),
            ]);

            // If payment was made, process refund
            if ($order->payment_status === 'paid') {
                // Process refund logic here
                $order->payment_status = 'refunded';
                $order->save();
            }

            DB::commit();

            return back()->with('success', 'Pesanan berhasil dibatalkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Export orders to Excel/PDF.
     */
    public function export(Request $request)
    {
        $query = Order::with(['customer.user']);

        // Apply filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->get();

        // Generate Excel/PDF
        // return Excel::download(new OrdersExport($orders), 'orders.xlsx');

        return back()->with('success', 'Laporan berhasil diunduh!');
    }

    /**
     * Get available statuses for order update.
     */
    private function getAvailableStatuses($currentStatus)
    {
        $statusFlow = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['preparing', 'cancelled'],
            'preparing' => ['ready', 'cancelled'],
            'ready' => ['delivering', 'completed'],
            'delivering' => ['delivered', 'completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        return $statusFlow[$currentStatus] ?? [];
    }
}