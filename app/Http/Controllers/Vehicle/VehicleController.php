<?php

namespace App\Http\Controllers\Vehicle;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vehicle\CreateVehicleRequest;
use App\Http\Requests\Vehicle\UpdateVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        try {
            $data = Vehicle::get();

            return response()->json([
                'message' => 'Get all vehicles',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateVehicleRequest $request)
    {
        try {
            $vehicle = Vehicle::create($request->validated());

            return response()->json([
                'message' => 'Vehicle created successfully',
                'data' => $vehicle
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $vehicle = Vehicle::where('id', $id)
                ->orWhere('vehicle_number', $id)
                ->first();

            if (empty($vehicle)) {
                return response()->json([
                    'message' => 'Vehicle not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular vehicle',
                'data' => $vehicle
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateVehicleRequest $request, $id)
    {
        try {
            $vehicle = Vehicle::where('id', $id)
                ->orWhere('vehicle_number', $id)
                ->first();

            if (empty($vehicle)) {
                return response()->json([
                    'message' => 'Vehicle not found'
                ], 422);
            }

            $vehicle->update($request->validated());

            return response()->json([
                'message' => 'Vehicle updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
