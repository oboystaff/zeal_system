<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Driver\CreateDriverRequest;
use App\Http\Requests\Driver\UpdateDriverRequest;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        try {
            $data = Driver::get();

            return response()->json([
                'message' => 'Get all drivers',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateDriverRequest $request)
    {
        try {
            $driver = Driver::create($request->validated());

            return response()->json([
                'message' => 'Driver created successfully',
                'data' => $driver
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $driver = Driver::query()->where('id', $id)
                ->orwhere('driver_id', $id)
                ->first();

            if (empty($driver)) {
                return response()->json([
                    'message' => 'Driver not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular driver',
                'data' => $driver
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateDriverRequest $request, $id)
    {
        try {
            $driver = Driver::query()->where('id', $id)
                ->orwhere('driver_id', $id)
                ->first();

            if (empty($driver)) {
                return response()->json([
                    'message' => 'Driver not found'
                ], 422);
            }

            $driver->update($request->validated());

            return response()->json([
                'message' => 'Driver updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
