<?php

namespace App\Http\Controllers\HazardClass;

use App\Http\Controllers\Controller;
use App\Http\Requests\HazardClass\CreateHazardClassRequest;
use App\Http\Requests\HazardClass\UpdateHazardClassRequest;
use App\Models\HazardClass;
use Illuminate\Http\Request;

class HarzardClassController extends Controller
{
    public function index()
    {
        try {
            $data = HazardClass::with(['createdBy'])->get();

            return response()->json([
                'message' => 'Get all hazard classes',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateHazardClassRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $hazardClass = HazardClass::create($data);

            return response()->json([
                'message' => 'Hazard class created successfully',
                'data' => $hazardClass
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $hazardclass = HazardClass::with(['createdBy'])->where('id', $id)
                ->first();

            if (empty($hazardclass)) {
                return response()->json([
                    'message' => 'Hazard class not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular hazard class',
                'data' => $hazardclass
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateHazardClassRequest $request, $id)
    {
        try {
            $hazardClass = HazardClass::with(['createdBy'])->where('id', $id)
                ->first();

            if (empty($hazardClass)) {
                return response()->json([
                    'message' => 'Hazard class not found'
                ], 422);
            }

            $hazardClass->update($request->validated());

            return response()->json([
                'message' => 'Hazard class updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
