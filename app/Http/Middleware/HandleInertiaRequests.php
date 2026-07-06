<?php
// app/Http/Middleware/HandleInertiaRequests.php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;
use App\Models\Cart;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? $this->getUserData($user) : null,
            ],
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info' => fn () => $request->session()->get('info'),
            ],
            'cart' => fn () => $this->getCartData($request),
            'notifications' => fn () => $this->getNotifications($request),
            'app' => [
                'name' => config('app.name', 'Ropizzumah'),
                'environment' => app()->environment(),
                'debug' => config('app.debug'),
            ],
            'settings' => fn () => $this->getSettings(),
        ];
    }

    /**
     * Get user data with all necessary information
     */
    private function getUserData($user): array
    {
        $data = [
            'id' => $user->id,
            'email' => $user->email,
            'phone' => $user->phone,
            'full_name' => $user->full_name,
            'role' => $user->role,
            'role_label' => $user->role_label,
            'is_active' => $user->is_active,
            'is_verified' => !is_null($user->email_verified_at),
            'profile_photo_url' => $user->profile_photo_url,
            'initials' => $user->initials,
            'created_at' => $user->created_at->toISOString(),
            'last_login' => $user->last_login?->toISOString(),
            'permissions' => $this->getUserPermissions($user),
        ];

        // Add customer data if user is customer
        if ($user->role === 'customer' && $user->customer) {
            $data['customer'] = [
                'id' => $user->customer->id,
                'loyalty_points' => $user->customer->loyalty_points,
                'loyalty_level' => $user->customer->loyalty_level,
                'total_orders' => $user->customer->total_orders,
                'total_spent' => $user->customer->total_spent,
                'loyalty_discount' => $user->customer->loyalty_discount,
                'points_to_next_level' => $user->customer->points_to_next_level,
            ];
        }

        // Add employee data if user is employee
        if ($user->role === 'employee' && $user->employee) {
            $data['employee'] = [
                'id' => $user->employee->id,
                'employee_code' => $user->employee->employee_code,
                'position' => $user->employee->position,
                'hire_date' => $user->employee->hire_date?->toISOString(),
                'tenure' => $user->employee->tenure,
                'shift_schedule' => $user->employee->shift_schedule,
            ];
        }

        // Add admin data if user is admin
        if ($user->role === 'admin' && $user->admin) {
            $data['admin'] = [
                'id' => $user->admin->id,
                'admin_level' => $user->admin->admin_level,
                'admin_level_label' => $user->admin->admin_level_label,
                'dashboard_preferences' => $user->admin->dashboard_preferences,
            ];
        }

        return $data;
    }

    /**
     * Get user permissions based on role
     */
    private function getUserPermissions($user): array
    {
        $permissions = [];

        switch ($user->role) {
            case 'admin':
                $permissions = [
                    'access_admin_panel' => true,
                    'manage_users' => true,
                    'manage_menus' => true,
                    'manage_orders' => true,
                    'manage_reservations' => true,
                    'manage_reports' => true,
                    'manage_content' => true,
                    'manage_payments' => true,
                    'manage_deliveries' => true,
                    'view_all_orders' => true,
                    'view_all_reservations' => true,
                    'export_reports' => true,
                    'manage_settings' => true,
                ];
                break;
                
            case 'employee':
                $permissions = [
                    'access_employee_panel' => true,
                    'view_orders' => true,
                    'update_order_status' => true,
                    'view_reservations' => true,
                    'update_reservation_status' => true,
                    'view_deliveries' => true,
                    'update_delivery_status' => true,
                    'view_assigned_tasks' => true,
                ];
                break;
                
            case 'customer':
                $permissions = [
                    'place_orders' => true,
                    'view_orders' => true,
                    'cancel_orders' => true,
                    'make_reservations' => true,
                    'view_reservations' => true,
                    'cancel_reservations' => true,
                    'submit_reviews' => true,
                    'view_profile' => true,
                    'update_profile' => true,
                    'view_loyalty' => true,
                    'redeem_points' => true,
                ];
                break;
                
            default:
                $permissions = [];
        }

        return $permissions;
    }

    /**
     * Get cart data for authenticated users
     */
    private function getCartData(Request $request): ?array
    {
        if (!$request->user() || $request->user()->role !== 'customer') {
            return null;
        }

        try {
            $cart = Cart::where('customer_id', $request->user()->customer->id)
                ->with(['items.menu'])
                ->first();

            if (!$cart) {
                return [
                    'items' => [],
                    'total_items' => 0,
                    'subtotal' => 0,
                    'total' => 0,
                ];
            }

            $items = $cart->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'menu_id' => $item->menu_id,
                    'menu_name' => $item->menu->name,
                    'menu_slug' => $item->menu->slug,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->price * $item->quantity,
                    'image' => $item->menu->image,
                    'notes' => $item->notes,
                    'customizations' => $item->customizations,
                ];
            });

            $subtotal = $items->sum('total');
            $tax = $subtotal * 0.11; // 11% tax
            $deliveryFee = $cart->delivery_fee ?? 0;
            $discount = $cart->discount ?? 0;
            $total = $subtotal + $tax + $deliveryFee - $discount;

            return [
                'items' => $items,
                'total_items' => $items->count(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'delivery_fee' => $deliveryFee,
                'discount' => $discount,
                'total' => $total,
                'type' => $cart->type ?? 'dine_in',
                'address_id' => $cart->address_id,
                'promo_code' => $cart->promo_code,
                'notes' => $cart->notes,
            ];

        } catch (\Exception $e) {
            // Return empty cart if there's an error
            return [
                'items' => [],
                'total_items' => 0,
                'subtotal' => 0,
                'total' => 0,
            ];
        }
    }

    /**
     * Get notifications for authenticated users
     */
    private function getNotifications(Request $request): ?array
    {
        if (!$request->user()) {
            return null;
        }

        try {
            $notifications = Notification::where('user_id', $request->user()->id)
                ->where('is_read', false)
                ->latest()
                ->limit(10)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'type' => $notification->type,
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'link' => $notification->link,
                        'is_read' => $notification->is_read,
                        'created_at' => $notification->created_at->diffForHumans(),
                    ];
                });

            $unreadCount = Notification::where('user_id', $request->user()->id)
                ->where('is_read', false)
                ->count();

            return [
                'items' => $notifications,
                'unread_count' => $unreadCount,
            ];

        } catch (\Exception $e) {
            return [
                'items' => [],
                'unread_count' => 0,
            ];
        }
    }

    /**
     * Get application settings
     */
    private function getSettings(): array
    {
        // You can load settings from database or config
        return [
            'site_name' => config('app.name', 'Ropizzumah'),
            'site_description' => 'Rumah Makan Pizza & Pasta Terbaik',
            'contact_phone' => config('app.contact_phone', '+62 812-3456-7890'),
            'contact_email' => config('app.contact_email', 'info@ropizzumah.com'),
            'address' => config('app.address', 'Jl. Ropizzumah No. 123, Jakarta'),
            'operational_hours' => config('app.operational_hours', '10:00 - 22:00 WIB'),
            'social_media' => [
                'facebook' => config('app.facebook_url', '#'),
                'instagram' => config('app.instagram_url', '#'),
                'twitter' => config('app.twitter_url', '#'),
                'youtube' => config('app.youtube_url', '#'),
            ],
            'payment_methods' => [
                'cash' => true,
                'credit_card' => true,
                'debit_card' => true,
                'e_wallet' => true,
                'bank_transfer' => true,
            ],
            'delivery_fee' => config('app.delivery_fee', 15000),
            'tax_percentage' => config('app.tax_percentage', 11),
            'min_order_for_delivery' => config('app.min_order_for_delivery', 50000),
            'free_delivery_min_order' => config('app.free_delivery_min_order', 150000),
            'loyalty_points_rate' => config('app.loyalty_points_rate', 100), // 1 point per Rp 100
            'loyalty_points_value' => config('app.loyalty_points_value', 100), // 1 point = Rp 100
        ];
    }
}