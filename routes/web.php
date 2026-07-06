<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Public
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProfileController;

// Dashboard
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;

// ================= ADMIN =================
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

// ================= EMPLOYEE =================
use App\Http\Controllers\Employee\OrderController as EmployeeOrderController;
use App\Http\Controllers\Employee\ReservationController as EmployeeReservationController;
use App\Http\Controllers\Employee\DeliveryController as EmployeeDeliveryController;

// ================= CUSTOMER =================
use App\Http\Controllers\Customer\MenuController as CustomerMenuController;
use App\Http\Controllers\Customer\CartController as CustomerCartController;
use App\Http\Controllers\Customer\CheckoutController as CustomerCheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ReservationController as CustomerReservationController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Customer\AddressController as CustomerAddressController;
use App\Http\Controllers\Customer\LoyaltyController as CustomerLoyaltyController;


use App\Models\User;
use Illuminate\Support\Facades\Hash;


/*
|--------------------------------------------------------------------------
| FORCE RESET ADMIN - DIPERBAIKI
|--------------------------------------------------------------------------
*/

Route::get('/force-reset-admin', function () {
    // Cari user
    $user = User::where('email', 'admin@ropizzumah.com')->first();
    
    if (!$user) {
        // Buat user jika belum ada
        $user = User::create([
            'full_name' => 'Admin Ropizzumah',
            'email' => 'admin@ropizzumah.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'role' => 'admin',
            'is_active' => 1,
            'email_verified_at' => now(),
        ]);
        
        // Buat customer profile
        \App\Models\Customer::create(['user_id' => $user->id]);
        
        // Buat admin profile
        \App\Models\Admin::create([
            'user_id' => $user->id,
            'admin_level' => 'super_admin',
        ]);
    } else {
        // Reset password
        $user->password = Hash::make('password123');
        $user->save();
    }
    
    // Test password
    $test = Hash::check('password123', $user->password);
    
    return response()->json([
        'status' => 'success',
        'message' => $test ? '✅ Admin siap login!' : '❌ Gagal reset password',
        'email' => 'admin@ropizzumah.com',
        'password' => 'password123',
        'test_result' => $test ? '✅ PASSED' : '❌ FAILED',
        'user' => [
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->full_name,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ],
    ]);
});

/*
|--------------------------------------------------------------------------
| TEST LOGIN - TAMBAHAN
|--------------------------------------------------------------------------
*/

Route::get('/test-login', function () {
    $credentials = [
        'email' => 'admin@ropizzumah.com',
        'password' => 'password123',
    ];
    
    $login = Auth::attempt($credentials);
    
    if ($login) {
        $user = Auth::user();
        return response()->json([
            'status' => 'success',
            'message' => '✅ Login berhasil!',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->full_name,
                'role' => $user->role,
            ],
        ]);
    }
    
    return response()->json([
        'status' => 'error',
        'message' => '❌ Login gagal!',
        'credentials' => $credentials,
    ]);
});

/*
|--------------------------------------------------------------------------
| MANUAL LOGIN - TAMBAHAN
|--------------------------------------------------------------------------
*/

Route::get('/manual-login', function () {
    $user = User::where('email', 'admin@ropizzumah.com')->first();
    
    if (!$user) {
        return redirect('/login')->with('error', 'User admin tidak ditemukan!');
    }
    
    Auth::login($user);
    return redirect('/admin/dashboard');
});

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/menu', [PublicController::class, 'menu'])->name('public.menu');
Route::get('/menu/{slug}', [PublicController::class, 'menuDetail'])->name('public.menu.detail');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->name('public.contact.submit');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // ==========================================
    // PROFILE ROUTES
    // ==========================================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::get('/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('change-password');
        Route::put('/change-password', [ProfileController::class, 'changePassword'])->name('change-password.update');
    });

    // ==========================================
    // DASHBOARD REDIRECT
    // ==========================================
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Menu Management
        Route::resource('menus', AdminMenuController::class);
        Route::post('/menus/{menu}/toggle-status', [AdminMenuController::class, 'toggleStatus'])->name('menus.toggle-status');

        // Category Management
        Route::resource('categories', AdminCategoryController::class);
        Route::post('/categories/reorder', [AdminCategoryController::class, 'reorder'])->name('categories.reorder');

        // Order Management
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

        // Reservation Management
        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::put('/reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.update-status');

        // Table Management
        Route::resource('tables', AdminTableController::class);

        // User Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::put('/users/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role');

        // Reports
        Route::get('/reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/menu', [AdminReportController::class, 'menu'])->name('reports.menu');
        Route::get('/reports/customers', [AdminReportController::class, 'customers'])->name('reports.customers');
        Route::get('/reports/delivery', [AdminReportController::class, 'delivery'])->name('reports.delivery');
        Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');

        // Content Management
        Route::resource('contents', AdminContentController::class);

        // Settings
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });

/*
|--------------------------------------------------------------------------
| Employee Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');

        // Orders
        Route::get('/orders', [EmployeeOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [EmployeeOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/status', [EmployeeOrderController::class, 'updateStatus'])->name('orders.update-status');

        // Reservations
        Route::get('/reservations', [EmployeeReservationController::class, 'index'])->name('reservations.index');
        Route::put('/reservations/{reservation}/status', [EmployeeReservationController::class, 'updateStatus'])->name('reservations.update-status');

        // Deliveries
        Route::get('/deliveries', [EmployeeDeliveryController::class, 'index'])->name('deliveries.index');
        Route::get('/deliveries/{delivery}', [EmployeeDeliveryController::class, 'show'])->name('deliveries.show');
        Route::put('/deliveries/{delivery}/status', [EmployeeDeliveryController::class, 'updateStatus'])->name('deliveries.update-status');
        Route::post('/deliveries/{delivery}/location', [EmployeeDeliveryController::class, 'updateLocation'])->name('deliveries.update-location');
    });

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        // Menu (Public with auth)
        Route::get('/menu', [CustomerMenuController::class, 'index'])->name('menu.index');
        Route::get('/menu/{slug}', [CustomerMenuController::class, 'show'])->name('menu.show');

        // Cart
        Route::get('/cart', [CustomerCartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add', [CustomerCartController::class, 'add'])->name('cart.add');
        Route::put('/cart/{cartItem}', [CustomerCartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{cartItem}', [CustomerCartController::class, 'remove'])->name('cart.remove');
        Route::delete('/cart/clear', [CustomerCartController::class, 'clear'])->name('cart.clear');

        // Checkout
        Route::get('/checkout', [CustomerCheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout/process', [CustomerCheckoutController::class, 'process'])->name('checkout.process');
        Route::get('/checkout/success/{order}', [CustomerCheckoutController::class, 'success'])->name('checkout.success');
        Route::get('/checkout/failed', [CustomerCheckoutController::class, 'failed'])->name('checkout.failed');

        // Orders
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/orders/{order}/track', [CustomerOrderController::class, 'track'])->name('orders.track');
        Route::get('/orders/{order}/invoice', [CustomerOrderController::class, 'invoice'])->name('orders.invoice');

        // Reservations
        Route::get('/reservations', [CustomerReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/create', [CustomerReservationController::class, 'create'])->name('reservations.create');
        Route::post('/reservations', [CustomerReservationController::class, 'store'])->name('reservations.store');
        Route::get('/reservations/{reservation}', [CustomerReservationController::class, 'show'])->name('reservations.show');
        Route::post('/reservations/{reservation}/cancel', [CustomerReservationController::class, 'cancel'])->name('reservations.cancel');
        Route::get('/reservations/check-availability', [CustomerReservationController::class, 'checkAvailability'])->name('reservations.check-availability');

        // Reviews
        Route::post('/orders/{order}/review', [CustomerReviewController::class, 'store'])->name('reviews.store');
        Route::put('/reviews/{review}', [CustomerReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [CustomerReviewController::class, 'destroy'])->name('reviews.destroy');

        // Addresses
        Route::resource('addresses', CustomerAddressController::class)->except(['show']);
        Route::put('/addresses/{address}/default', [CustomerAddressController::class, 'setDefault'])->name('addresses.set-default');

        // Loyalty Points
        Route::get('/loyalty', [CustomerLoyaltyController::class, 'index'])->name('loyalty.index');
        Route::post('/loyalty/redeem', [CustomerLoyaltyController::class, 'redeem'])->name('loyalty.redeem');
        Route::get('/loyalty/history', [CustomerLoyaltyController::class, 'history'])->name('loyalty.history');
    });

/*
|--------------------------------------------------------------------------
| Fallback Route (404)
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return inertia('Errors/404');
})->name('fallback');