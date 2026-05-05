<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with('table')->latest();

        if ($this->wantsJsonResponse($request)) {
            $validated = $request->validate([
                'status' => 'nullable|in:pending,confirmed,cancelled,completed',
                'per_page' => 'nullable|integer|min:1|max:50',
            ]);

            if (! empty($validated['status'])) {
                $query->where('status', $validated['status']);
            }

            return ReservationResource::collection($query->paginate($validated['per_page'] ?? 15));
        }

        $reservations = $query->paginate(15);

        return view('admin.reservation', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('table');

        return response()->json([
            'data' => new ReservationResource($reservation),
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $reservation->update(['status' => $validated['status']]);

        if ($this->wantsJsonResponse($request)) {
            return response()->json([
                'message' => 'Reservation status updated successfully.',
                'data' => new ReservationResource($reservation->fresh('table')),
            ]);
        }

        return back()->with('success', 'Reservation status updated!');
    }

    public function getStats()
    {
        return response()->json([
            'total' => Reservation::count(),
            'pending' => Reservation::where('status', 'pending')->count(),
            'confirmed' => Reservation::where('status', 'confirmed')->count(),
            'completed' => Reservation::where('status', 'completed')->count(),
            'cancelled' => Reservation::where('status', 'cancelled')->count(),
            'today' => Reservation::whereDate('reservation_date', today())->count(),
        ]);
    }

    protected function wantsJsonResponse(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }
}
