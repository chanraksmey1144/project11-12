<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'table_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'guests',
        'reservation_date',
        'reservation_time',
        'status',
        'special_requests',
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * Check if the reservation is happening within the next 60 minutes.
     */
    public function isImminent(): bool
    {
        if (! $this->reservation_date || ! $this->reservation_time) {
            return false;
        }

        $time = $this->normalizeReservationTime($this->reservation_time);
        if (! $time) {
            return false;
        }

        $reservationDateTime = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $this->reservation_date->format('Y-m-d').' '.$time
        );

        $now = now();

        return $reservationDateTime->betweenIncluded($now, $now->copy()->addHour());
    }

    protected function normalizeReservationTime(mixed $value): ?string
    {
        if ($value instanceof Carbon) {
            return $value->format('H:i:s');
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        if (preg_match('/^\d{2}:\d{2}$/', $value)) {
            return $value.':00';
        }

        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $value)) {
            return $value;
        }

        try {
            return Carbon::parse($value)->format('H:i:s');
        } catch (\Throwable) {
            return null;
        }
    }
}
