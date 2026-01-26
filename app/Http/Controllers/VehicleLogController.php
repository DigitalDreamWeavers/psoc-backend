<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// ADD THIS LINE:
use App\Models\VehicleLog;

class VehicleLogController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_type' => 'required|string',
            'vehicle_color' => 'required|string',
            'confidence' => 'nullable|numeric',
            'image_path' => 'nullable|string',
            'detected_at' => 'required|date',
        ]);

        $log = VehicleLog::create($data); // now Laravel knows which class to use
        return response()->json($log, 201);
    }

    public function index()
    {
        return VehicleLog::orderBy('detected_at','desc')->get();
    }
}
