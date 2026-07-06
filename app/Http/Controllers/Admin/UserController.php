<?php
// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::with(['customer', 'employee', 'admin']);

        // Filter by role
        if ($request->role) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->status !== null) {
            $query->where('is_active', $request->status);
        }

        // Filter by verified
        if ($request->verified !== null) {
            if ($request->verified) {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%")
                  ->orWhere('phone', 'LIKE', "%{$request->search}%");
            });
        }

        // Sorting
        $sortField = $request->sort_field ?? 'created_at';
        $sortDirection = $request->sort_direction ?? 'desc';
        $query->orderBy($sortField, $sortDirection);

        $users = $query->paginate(15)->withQueryString();

        // Get role counts
        $roleCounts = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get()
            ->pluck('total', 'role');

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['role', 'status', 'verified', 'search', 'sort_field', 'sort_direction']),
            'roleCounts' => $roleCounts,
        ]);
    }

    /**
     * Show form to create new user.
     */
    public function create()
    {
        return Inertia::render('Admin/Users/Create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,employee,admin',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => $request->is_active ?? true,
            ]);

            // Create role-specific profile
            switch ($request->role) {
                case 'customer':
                    Customer::create(['user_id' => $user->id]);
                    break;
                case 'employee':
                    Employee::create([
                        'user_id' => $user->id,
                        'employee_code' => 'EMP-' . Str::random(6),
                        'hire_date' => now(),
                    ]);
                    break;
                case 'admin':
                    Admin::create([
                        'user_id' => $user->id,
                        'admin_level' => 'content_manager',
                    ]);
                    break;
            }

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menambahkan user: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load(['customer', 'employee', 'admin']);

        // Get user activity
        $activity = [
            'orders' => $user->orders()->count(),
            'total_spent' => $user->orders()->where('status', 'completed')->sum('total'),
            'reservations' => $user->reservations()->count(),
            'reviews' => $user->reviews()->count(),
            'last_login' => $user->last_login,
            'member_since' => $user->created_at,
        ];

        // Get recent orders
        $recentOrders = $user->orders()
            ->with(['items.menu'])
            ->latest()
            ->limit(10)
            ->get();

        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
            'activity' => $activity,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Show form to edit user.
     */
    public function edit(User $user)
    {
        $user->load(['customer', 'employee', 'admin']);

        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'role' => 'required|in:customer,employee,admin',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $user->update([
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'role' => $request->role,
                'is_active' => $request->is_active ?? true,
            ]);

            // If password is provided, update it
            if ($request->filled('password')) {
                $request->validate([
                    'password' => 'string|min:8|confirmed',
                ]);
                $user->password = Hash::make($request->password);
                $user->save();
            }

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui user: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        // Check if user has orders
        if ($user->orders()->count() > 0) {
            return back()->with('error', 'User tidak dapat dihapus karena memiliki pesanan!');
        }

        try {
            DB::beginTransaction();

            // Delete related profiles
            if ($user->customer) {
                $user->customer->delete();
            }
            if ($user->employee) {
                $user->employee->delete();
            }
            if ($user->admin) {
                $user->admin->delete();
            }

            $user->delete();

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(User $user)
    {
        // Prevent deactivating yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri!');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "User berhasil {$status}!");
    }

    /**
     * Toggle user verification status.
     */
    public function toggleVerified(User $user)
    {
        if ($user->hasVerifiedEmail()) {
            $user->email_verified_at = null;
            $message = 'User berhasil di-unverify!';
        } else {
            $user->email_verified_at = now();
            $message = 'User berhasil diverifikasi!';
        }
        
        $user->save();

        return back()->with('success', $message);
    }

    /**
     * Reset user password.
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password user berhasil direset!');
    }

    /**
     * Change user role.
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:customer,employee,admin',
        ]);

        // Prevent changing own role
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role sendiri!');
        }

        try {
            DB::beginTransaction();

            $oldRole = $user->role;
            $newRole = $request->role;

            // Delete old profile
            if ($oldRole === 'customer' && $user->customer) {
                $user->customer->delete();
            }
            if ($oldRole === 'employee' && $user->employee) {
                $user->employee->delete();
            }
            if ($oldRole === 'admin' && $user->admin) {
                $user->admin->delete();
            }

            // Create new profile
            switch ($newRole) {
                case 'customer':
                    Customer::create(['user_id' => $user->id]);
                    break;
                case 'employee':
                    Employee::create([
                        'user_id' => $user->id,
                        'employee_code' => 'EMP-' . Str::random(6),
                        'hire_date' => now(),
                    ]);
                    break;
                case 'admin':
                    Admin::create([
                        'user_id' => $user->id,
                        'admin_level' => 'content_manager',
                    ]);
                    break;
            }

            $user->role = $newRole;
            $user->save();

            DB::commit();

            return back()->with('success', "Role user berhasil diubah dari {$oldRole} ke {$newRole}!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengubah role: ' . $e->getMessage());
        }
    }

    /**
     * Bulk action on users.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'action' => 'required|in:activate,deactivate,verify,unverify,delete',
        ]);

        $userIds = $request->user_ids;

        // Prevent self action
        if (in_array(auth()->id(), $userIds)) {
            return back()->with('error', 'Anda tidak dapat melakukan aksi pada akun sendiri!');
        }

        try {
            DB::beginTransaction();

            switch ($request->action) {
                case 'activate':
                    User::whereIn('id', $userIds)->update(['is_active' => true]);
                    $message = 'User berhasil diaktifkan!';
                    break;
                case 'deactivate':
                    User::whereIn('id', $userIds)->update(['is_active' => false]);
                    $message = 'User berhasil dinonaktifkan!';
                    break;
                case 'verify':
                    User::whereIn('id', $userIds)->update(['email_verified_at' => now()]);
                    $message = 'User berhasil diverifikasi!';
                    break;
                case 'unverify':
                    User::whereIn('id', $userIds)->update(['email_verified_at' => null]);
                    $message = 'User berhasil di-unverify!';
                    break;
                case 'delete':
                    // Check if users have orders
                    $hasOrders = User::whereIn('id', $userIds)
                        ->whereHas('orders')
                        ->exists();
                    
                    if ($hasOrders) {
                        return back()->with('error', 'Beberapa user memiliki pesanan dan tidak dapat dihapus!');
                    }

                    // Delete users and their profiles
                    foreach ($userIds as $userId) {
                        $user = User::find($userId);
                        if ($user->customer) $user->customer->delete();
                        if ($user->employee) $user->employee->delete();
                        if ($user->admin) $user->admin->delete();
                        $user->delete();
                    }
                    $message = 'User berhasil dihapus!';
                    break;
                default:
                    return back()->with('error', 'Aksi tidak valid!');
            }

            DB::commit();

            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal melakukan aksi: ' . $e->getMessage());
        }
    }

    /**
     * Export users to Excel/CSV.
     */
    public function export(Request $request)
    {
        $query = User::with(['customer', 'employee', 'admin']);

        // Apply filters
        if ($request->role) {
            $query->where('role', $request->role);
        }
        if ($request->status !== null) {
            $query->where('is_active', $request->status);
        }

        $users = $query->get();

        // Generate Excel/CSV
        // return Excel::download(new UsersExport($users), 'users.xlsx');

        return back()->with('success', 'Laporan user berhasil diunduh!');
    }

    /**
     * Get user statistics.
     */
    public function stats()
    {
        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'unverified' => User::whereNull('email_verified_at')->count(),
            'by_role' => User::select('role', DB::raw('count(*) as total'))
                ->groupBy('role')
                ->get(),
            'new_this_month' => User::whereMonth('created_at', now()->month)->count(),
            'new_this_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()])->count(),
        ];

        return response()->json($stats);
    }
}