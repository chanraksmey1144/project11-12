<?php

namespace Tests\Unit;

use App\Models\Reservation;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    public function test_reservation_is_imminent_when_within_the_next_hour(): void
    {
        $reservation = new Reservation([
            'reservation_date' => now()->toDateString(),
            'reservation_time' => now()->addMinutes(30)->format('H:i'),
        ]);

        $this->assertTrue($reservation->isImminent());
    }

    public function test_reservation_is_not_imminent_when_more_than_one_hour_away(): void
    {
        $reservation = new Reservation([
            'reservation_date' => now()->toDateString(),
            'reservation_time' => now()->addMinutes(90)->format('H:i'),
        ]);

        $this->assertFalse($reservation->isImminent());
    }

    public function test_reservation_is_not_imminent_with_invalid_time_value(): void
    {
        $reservation = new Reservation([
            'reservation_date' => now()->toDateString(),
            'reservation_time' => 'invalid-time',
        ]);

        $this->assertFalse($reservation->isImminent());
    }
}
