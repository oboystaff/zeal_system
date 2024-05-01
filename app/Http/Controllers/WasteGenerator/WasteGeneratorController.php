<?php

namespace App\Http\Controllers\WasteGenerator;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteGenerator\CreateWasteGeneratorRequest;
use App\Http\Requests\WasteGenerator\UpdateWasteGeneratorRequest;
use App\Models\WasteGenerator;
use Illuminate\Http\Request;

class WasteGeneratorController extends Controller
{
    public function index()
    {
        try {
            $data = WasteGenerator::with(['pickup.schedule', 'wasteType', 'hazardClass'])->get();

            return response()->json([
                'message' => 'Get all waste generators',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateWasteGeneratorRequest $request)
    {
        try {
            $pickupExist = WasteGenerator::where('pickup_id', $request->validated('pickup_id'))->first();

            if (!empty($pickupExist)) {
                return response()->json([
                    'message' => 'Pickup already exist for this schedule'
                ], 422);
            }

            $wasteGenerator = WasteGenerator::create($request->validated());

            return response()->json([
                'message' => 'Waste generator created successfully',
                'data' => $wasteGenerator
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $wasteGenerator = WasteGenerator::with(['pickup.schedule', 'wasteType', 'hazardClass'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteGenerator)) {
                return response()->json([
                    'message' => 'Waste Generator not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular waste Generator',
                'data' => $wasteGenerator
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateWasteGeneratorRequest $request, $id)
    {
        try {
            $wasteGenerator = WasteGenerator::with(['pickup.schedule', 'wasteType', 'hazardClass'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteGenerator)) {
                return response()->json([
                    'message' => 'Waste Generator not found'
                ], 422);
            }

            $wasteGenerator->update($request->validated());

            return response()->json([
                'message' => 'Waste Generator updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
