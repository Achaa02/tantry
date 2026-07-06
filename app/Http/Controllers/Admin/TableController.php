<?php
// app/Http/Controllers/Admin/TableController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TableController extends Controller
{
    /**
     * Display a listing of tables.
     */
    public function index(Request $request)
    {
        $query = Table::query();

        // Filter by availability
        if ($request->availability !== null) {
            $query->where('is_available', $request->availability);
        }

        // Filter by location
        if ($request->location) {
            $query->where('location', $request->location);
        }

        // Filter by capacity
        if ($request->capacity) {
            $query->where('capacity', '>=', $request->capacity);
        }

        // Search
        if ($request->search) {
            $query->where('number', 'LIKE', "%{$request->search}%");
        }

        $tables = $query->orderBy('number', 'asc')->get();

        // Get current reservations for each table
        $today = now()->toDateString();
        $currentReservations = Reservation::whereDate('date', $today)
            ->whereIn('status', ['pending', 'confirmed', 'seated'])
            ->get()
            ->keyBy('table_id');

        return Inertia::render('Admin/Tables/Index', [
            'tables' => $tables,
            'currentReservations' => $currentReservations,
            'filters' => $request->only(['availability', 'location', 'capacity', 'search']),
        ]);
    }

    /**
     * Show form to create new table.
     */
    public function create()
    {
        return Inertia::render('Admin/Tables/Create');
    }

    /**
     * Store a newly created table.
     */
    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|string|max:20|unique:tables',
            'capacity' => 'required|integer|min:1|max:20',
            'location' => 'nullable|string|max:50',
        ]);

        $table = Table::create([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'location' => $request->location,
            'is_available' => true,
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil ditambahkan!');
    }

    /**
     * Display the specified table.
     */
    public function show(Table $table)
    {
        // Get reservations for this table
        $reservations = $table->reservations()
            ->with(['customer.user'])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->limit(10)
            ->get();

        // Get today's reservations
        $todayReservations = $table->reservations()
            ->whereDate('date', now()->toDateString())
            ->whereIn('status', ['pending', 'confirmed', 'seated'])
            ->orderBy('time', 'asc')
            ->get();

        return Inertia::render('Admin/Tables/Show', [
            'table' => $table,
            'reservations' => $reservations,
            'todayReservations' => $todayReservations,
        ]);
    }

    /**
     * Show form to edit table.
     */
    public function edit(Table $table)
    {
        return Inertia::render('Admin/Tables/Edit', [
            'table' => $table,
        ]);
    }

    /**
     * Update the specified table.
     */
    public function update(Request $request, Table $table)
    {
        $request->validate([
            'number' => 'required|string|max:20|unique:tables,number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:20',
            'location' => 'nullable|string|max:50',
        ]);

        $table->update([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil diperbarui!');
    }

    /**
     * Remove the specified table.
     */
    public function destroy(Table $table)
    {
        // Check if table has active reservations
        $activeReservations = $table->reservations()
            ->whereIn('status', ['pending', 'confirmed', 'seated'])
            ->whereDate('date', '>=', now()->toDateString())
            ->exists();

        if ($activeReservations) {
            return back()->with('error', 'Meja tidak dapat dihapus karena memiliki reservasi aktif!');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus!');
    }

    /**
     * Toggle table availability.
     */
    public function toggleAvailability(Table $table)
    {
        // Check if table has active reservations before making unavailable
        if ($table->is_available) {
            $activeReservations = $table->reservations()
                ->whereIn('status', ['pending', 'confirmed', 'seated'])
                ->whereDate('date', '>=', now()->toDateString())
                ->exists();

            if ($activeReservations) {
                return back()->with('error', 'Meja tidak dapat dinonaktifkan karena memiliki reservasi aktif!');
            }
        }

        $table->is_available = !$table->is_available;
        $table->save();

        $status = $table->is_available ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Meja berhasil {$status}!");
    }

    /**
     * Bulk update table availability.
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'table_ids' => 'required|array',
            'table_ids.*' => 'exists:tables,id',
            'action' => 'required|in:available,unavailable',
        ]);

        $tableIds = $request->table_ids;
        $isAvailable = $request->action === 'available';

        // Check for active reservations before making unavailable
        if (!$isAvailable) {
            $hasActiveReservations = Table::whereIn('id', $tableIds)
                ->whereHas('reservations', function ($q) {
                    $q->whereIn('status', ['pending', 'confirmed', 'seated'])
                      ->whereDate('date', '>=', now()->toDateString());
                })
                ->exists();

            if ($hasActiveReservations) {
                return back()->with('error', 'Beberapa meja memiliki reservasi aktif dan tidak dapat dinonaktifkan!');
            }
        }

        Table::whereIn('id', $tableIds)->update(['is_available' => $isAvailable]);

        $status = $isAvailable ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "{$tableIds->count()} meja berhasil {$status}!");
    }

    /**
     * Get table availability for specific date/time.
     */
    public function availability(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'nullable',
        ]);

        $query = Table::where('is_available', true);

        // If time is provided, check reservations
        if ($request->time) {
            $bookedTableIds = Reservation::where('date', $request->date)
                ->where('time', '<=', $request->time)
                ->whereIn('status', ['pending', 'confirmed', 'seated'])
                ->pluck('table_id')
                ->toArray();

            $query->whereNotIn('id', $bookedTableIds);
        }

        $tables = $query->orderBy('number')->get();

        return response()->json([
            'tables' => $tables,
            'count' => $tables->count(),
        ]);
    }

    /**
     * Get table layout/status for dashboard.
     */
    public function layout()
    {
        $tables = Table::orderBy('number')->get();

        $today = now()->toDateString();
        $activeReservations = Reservation::whereDate('date', $today)
            ->whereIn('status', ['pending', 'confirmed', 'seated'])
            ->get()
            ->keyBy('table_id');

        $tableStatus = $tables->map(function ($table) use ($activeReservations) {
            $reservation = $activeReservations->get($table->id);
            
            return [
                'id' => $table->id,
                'number' => $table->number,
                'capacity' => $table->capacity,
                'location' => $table->location,
                'is_available' => $table->is_available,
                'status' => $reservation ? $reservation->status : ($table->is_available ? 'available' : 'unavailable'),
                'reservation' => $reservation ? [
                    'id' => $reservation->id,
                    'customer_name' => $reservation->customer->user->full_name,
                    'time' => $reservation->time,
                    'guests' => $reservation->guests,
                ] : null,
            ];
        });

        return Inertia::render('Admin/Tables/Layout', [
            'tables' => $tableStatus,
        ]);
    }
}