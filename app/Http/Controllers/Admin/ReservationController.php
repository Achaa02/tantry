<?php
// app/Http/Controllers/Admin/ReservationController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index(Request $request)
    {
        $query = Reservation::with(['customer.user', 'table']);

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->date) {
            $query->whereDate('date', $request->date);
        } else {
            $query->whereDate('date', '>=', now()->toDateString());
        }

        // Search by customer name or reservation code
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('code', 'LIKE', "%{$request->search}%")
                  ->orWhereHas('customer.user', function ($q2) use ($request) {
                      $q2->where('full_name', 'LIKE', "%{$request->search}%");
                  });
            });
        }

        $reservations = $query->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->paginate(15)
            ->withQueryString();

        // Get available tables for quick assign
        $availableTables = Table::where('is_available', true)
            ->orderBy('number')
            ->get();

        // Get status counts
        $statusCounts = Reservation::select('status', DB::raw('count(*) as total'))
            ->whereDate('date', '>=', now()->toDateString())
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        return Inertia::render('Admin/Reservations/Index', [
            'reservations' => $reservations,
            'availableTables' => $availableTables,
            'statusCounts' => $statusCounts,
            'filters' => $request->only(['status', 'date', 'search']),
        ]);
    }

    /**
     * Display the specified reservation.
     */
    public function show(Reservation $reservation)
    {
        $reservation->load(['customer.user', 'table']);

        // Get customer reservation history
        $customerHistory = Reservation::where('customer_id', $reservation->customer_id)
            ->where('id', '!=', $reservation->id)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        // Get available tables
        $availableTables = Table::where('is_available', true)
            ->where('capacity', '>=', $reservation->guests)
            ->orderBy('number')
            ->get();

        return Inertia::render('Admin/Reservations/Show', [
            'reservation' => $reservation,
            'customerHistory' => $customerHistory,
            'availableTables' => $availableTables,
        ]);
    }

    /**
     * Update reservation status.
     */
    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,seated,completed,cancelled,no_show',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $oldStatus = $reservation->status;
            $reservation->status = $request->status;

            // If status is seated, set check_in time
            if ($request->status === 'seated') {
                $reservation->checked_in = now();
                if ($reservation->table) {
                    $reservation->table->markAsUnavailable();
                }
            }

            // If status is completed, set check_out time
            if ($request->status === 'completed') {
                $reservation->checked_out = now();
                if ($reservation->table) {
                    $reservation->table->markAsAvailable();
                }
            }

            // If status is cancelled or no_show, make table available
            if (in_array($request->status, ['cancelled', 'no_show'])) {
                if ($reservation->table) {
                    $reservation->table->markAsAvailable();
                }
            }

            // If status is confirmed, mark table as unavailable
            if ($request->status === 'confirmed') {
                if ($reservation->table) {
                    $reservation->table->markAsUnavailable();
                }
            }

            $reservation->save();

            // Log status change
            // ReservationStatusLog::create([...]);

            DB::commit();

            $message = [
                'confirmed' => 'Reservasi berhasil dikonfirmasi!',
                'seated' => 'Pelanggan sudah datang!',
                'completed' => 'Reservasi selesai!',
                'cancelled' => 'Reservasi dibatalkan!',
                'no_show' => 'Pelanggan tidak datang!',
            ][$request->status] ?? 'Status reservasi berhasil diperbarui!';

            return back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Assign table to reservation.
     */
    public function assignTable(Request $request, Reservation $reservation)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
        ]);

        $table = Table::find($request->table_id);

        if (!$table->is_available) {
            return back()->with('error', 'Meja tidak tersedia!');
        }

        try {
            DB::beginTransaction();

            // Make previous table available if exists
            if ($reservation->table_id) {
                $oldTable = Table::find($reservation->table_id);
                if ($oldTable) {
                    $oldTable->markAsAvailable();
                }
            }

            $reservation->table_id = $request->table_id;
            $reservation->save();

            $table->markAsUnavailable();

            DB::commit();

            return back()->with('success', 'Meja berhasil ditugaskan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menugaskan meja: ' . $e->getMessage());
        }
    }

    /**
     * Check table availability for date/time.
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'guests' => 'required|integer|min:1',
        ]);

        // Find available tables
        $bookedTableIds = Reservation::where('date', $request->date)
            ->where('time', '<=', $request->time)
            ->whereIn('status', ['pending', 'confirmed', 'seated'])
            ->pluck('table_id')
            ->toArray();

        $availableTables = Table::where('is_available', true)
            ->where('capacity', '>=', $request->guests)
            ->whereNotIn('id', $bookedTableIds)
            ->orderBy('number')
            ->get();

        return response()->json([
            'available' => $availableTables->isNotEmpty(),
            'tables' => $availableTables,
            'message' => $availableTables->isNotEmpty() 
                ? 'Meja tersedia!' 
                : 'Tidak ada meja tersedia untuk waktu tersebut.',
        ]);
    }

    /**
     * Cancel reservation.
     */
    public function cancel(Request $request, Reservation $reservation)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if (!in_array($reservation->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Reservasi ini tidak dapat dibatalkan.');
        }

        try {
            DB::beginTransaction();

            $reservation->status = 'cancelled';
            $reservation->special_request = $request->reason;
            $reservation->save();

            if ($reservation->table) {
                $reservation->table->markAsAvailable();
            }

            DB::commit();

            return back()->with('success', 'Reservasi berhasil dibatalkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan reservasi: ' . $e->getMessage());
        }
    }
}