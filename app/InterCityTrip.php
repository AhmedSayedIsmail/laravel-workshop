<?php

namespace App;

class InterCityTrip implements TripFactory
{

    public function tripCalculation(array $data): array
    {
        //Logic
        $baseFuelCost = $data['distance_km'] * 4;
        $customFees = 2000;
        $insurance = 1500;
        $total = $baseFuelCost + $customFees + $insurance;
        return [
            'total_cost' => $total,
            'details' => [
                'base_fuel_cost' => $baseFuelCost,
                'custom_fees' => $customFees,
                'insurance' => $insurance
            ]
        ];
    }
}
