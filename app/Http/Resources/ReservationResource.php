<?php

namespace App\Http\Resources;

use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $reservationTime = $this->reservation_time;
        if ($reservationTime instanceof CarbonInterface) {
            $reservationTime = $reservationTime->format('H:i');
        } elseif (is_string($reservationTime) && strlen($reservationTime) >= 5) {
            $reservationTime = substr($reservationTime, 0, 5);
        } else {
            $reservationTime = null;
        }

        return [
            'id' => $this->id,
            'table_id' => $this->table_id,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'guests' => $this->guests,
            'reservation_date' => optional($this->reservation_date)->toDateString(),
            'reservation_time' => $reservationTime,
            'status' => $this->status,
            'special_requests' => $this->special_requests,
            'table' => TableResource::make($this->whenLoaded('table')),
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}
