<?php

namespace App\Http\Controllers\Web\Vehicle;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Vehicle\CreateVehicleRequest;
use App\Http\Requests\Web\Vehicle\UpdateVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::orderBy('created_at', 'DESC')->get();

        return view('vehicles.index')->with([
            'vehicles' => $vehicles
        ]);
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(CreateVehicleRequest $request)
    {
        try {
            Vehicle::create($request->validated());

            return redirect()->route('vehicles.index')->with('status', 'Vehicle created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(Vehicle $vehicle)
    {
        return view('vehicles.show')->with([
            'vehicle' => $vehicle
        ]);
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit')->with([
            'vehicle' => $vehicle
        ]);
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        try {
            $vehicle->update($request->validated());

            return redirect()->route('vehicles.index')->with('status', 'Vehicle updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
