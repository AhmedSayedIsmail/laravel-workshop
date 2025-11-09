<?php

namespace App\Http\Controllers;

use App\ElectricalMaintenanceFactory;
use App\EngineMaintenanceFactory;
use App\TiresMaintenanceFactory;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function storeMintaine(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|integer',
            'issue_type' => 'required|string',
            'description' => 'required|string',
        ]);
        $maintenanceHandler = null;
        match (strtolower($validated['issue_type'])) {
            'engine' => $maintenanceHandler = new EngineMaintenanceFactory(),
            'tires' => $maintenanceHandler = new TiresMaintenanceFactory(),
            'electrical' => $maintenanceHandler = new ElectricalMaintenanceFactory(),
            default => throw new \InvalidArgumentException("Unknown maintenance type: {$validated['issue_type']}"),
        };
        $maintenanceHandler->mentain();
        return response()->json([
            'message' => 'Maintenance request processed successfully.'
        ]);
    }
}
