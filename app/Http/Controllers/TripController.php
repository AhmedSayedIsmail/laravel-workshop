<?php

namespace App\Http\Controllers;

use App\InterCityTrip;
use App\InternationalTrip;
use App\LocalTrip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    //
    public function calculateTrip(Request $request)
    {   //Here I Use Abstract Factory
        $validated = $request->validate([
            'type' => 'required|string',
            'distance_km' => 'required|numeric|min:1',
            'duration_hours' => 'required|numeric|min:0',
        ]);
        match (strtolower($validated['type'])) {
            'local' => $trip = new LocalTrip(),
            'interCity' => $trip = new InterCityTrip(),
            'international' => $trip = new InternationalTrip(),
            default => throw new \InvalidArgumentException("Unknown maintenance type: {$validated['type']}"),
        };
        $trip->tripCalculation($validated);
        return response()->json($trip->tripCalculation($validated));
    }
}
