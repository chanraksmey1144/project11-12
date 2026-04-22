<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationManagementController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('table')
            ->latest()
            ->paginate(15);

        return view('admin.reservation', compact('reservations'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $reservation->update(['status' => $validated['status']]);

        return back()->with('success', 'Reservation status updated!');
    }
}
