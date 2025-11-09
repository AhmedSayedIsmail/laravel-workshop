<?php

namespace App;

class InternationalTrip implements TripFactory
{
    public function tripCalculation(array $data): array
    {
        //Logic
        $fuelCostPerKm = 5;
        $vehicleConsumption = 1.8;
        $baseFuelCost = $data['distance_km'] * $fuelCostPerKm;
        $consumptionCost = $baseFuelCost * $vehicleConsumption;
        $total = $baseFuelCost + $consumptionCost;
        return [
            'total_cost' => $total,
            'details' => [
                'base_fuel_cost' => $baseFuelCost,
                'consumption_cost' => $consumptionCost
            ]
        ];
    }
}
