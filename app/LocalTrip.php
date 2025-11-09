<?php

namespace App;

use Illuminate\Support\Facades\Log;

class LocalTrip implements TripFactory
{
    public function tripCalculation(array $data): array
    {
        //Logic
        $pricePerKm = 10;
        $pricePerHour = 80;
        $total = ($data['distance_km'] * $pricePerKm) + ($data['duration_hours'] * $pricePerHour);
        return [
            'total_cost' => $total,
            'details' => [
                'distance_cost' => $data['distance_km'] * $pricePerKm,
                'duration_cost' => $data['duration_hours'] * $pricePerHour
            ]
        ];
    }
}
