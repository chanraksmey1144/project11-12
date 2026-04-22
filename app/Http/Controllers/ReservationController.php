<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function create()
    {
        return view('reservations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'guests' => 'required|integer|min:1|max:20',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|date_format:H:i',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        if (! empty($data['table_id'])) {
            $table = Table::query()->find($data['table_id']);

            if ($table && $data['guests'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'table_id' => ['The selected table does not have enough seats for this reservation.'],
                ]);
            }
        }

        $reservation = Reservation::create([
            ...$data,
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        session([
            'guest_reservation_ids' => collect(session('guest_reservation_ids', []))
                ->push($reservation->id)
                ->unique()
                ->values()
                ->all(),
        ]);

        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Reservation created successfully!');
    }

    public function show(Reservation $reservation)
    {
        $user = auth()->user();
        $hasSessionAccess = in_array($reservation->id, session('guest_reservation_ids', []), true);

        abort_unless(
            $hasSessionAccess || ($user && ($user->isStaff() || $reservation->user_id === $user->id)),
            403
        );

        $reservation->load('table');

        return view('reservations.show', compact('reservation'));
    }
}
