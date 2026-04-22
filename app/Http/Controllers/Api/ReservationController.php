<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,confirmed,cancelled,completed',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        $query = $request->user()
            ->reservations()
            ->with('table')
            ->latest();

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return ReservationResource::collection($query->paginate($validated['per_page'] ?? 10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'nullable|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'guests' => 'required|integer|min:1|max:20',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|date_format:H:i',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        if (! empty($validated['table_id'])) {
            $table = Table::query()->find($validated['table_id']);

            if ($table && $validated['guests'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'table_id' => ['The selected table does not have enough seats for this reservation.'],
                ]);
            }
        }

        $reservation = Reservation::create([
            ...$validated,
            'user_id' => $request->user()?->id,
            'status' => 'pending',
        ]);

        $reservation->load('table');

        return response()->json([
            'message' => 'Reservation created successfully.',
            'data' => new ReservationResource($reservation),
        ], 201);
    }

    public function show(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);

        $reservation->load('table');

        return response()->json([
            'data' => new ReservationResource($reservation),
        ]);
    }
}
