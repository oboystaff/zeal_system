<?php

namespace App\Http\Controllers\WasteType;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteType\CreateWasteTypeRequest;
use App\Http\Requests\WasteType\UpdateWasteTypeRequest;
use App\Models\WasteType;
use Illuminate\Http\Request;

class WasteTypeController extends Controller
{
    public function index()
    {
        try {
            $data = WasteType::with(['createdBy'])->get();

            return response()->json([
                'message' => 'Get all weaste types',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateWasteTypeRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $wasteType = WasteType::create($data);

            return response()->json([
                'message' => 'Waste type created successfully',
                'data' => $wasteType
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $wasteType = WasteType::with(['createdBy'])->where('id', $id)
                ->first();

            if (empty($wasteType)) {
                return response()->json([
                    'message' => 'Waste type not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular waste type',
                'data' => $wasteType
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateWasteTypeRequest $request, $id)
    {
        try {
            $wasteType = WasteType::with(['createdBy'])->where('id', $id)
                ->first();

            if (empty($wasteType)) {
                return response()->json([
                    'message' => 'Waste type not found'
                ], 422);
            }

            $wasteType->update($request->validated());

            return response()->json([
                'message' => 'Waste type updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
