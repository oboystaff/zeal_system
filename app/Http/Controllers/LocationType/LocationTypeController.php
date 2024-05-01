<?php

namespace App\Http\Controllers\LocationType;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationType\CreateLocationTypeRequest;
use App\Http\Requests\LocationType\UpdateLocationTypeRequest;
use App\Models\LocationType;
use Illuminate\Http\Request;

class LocationTypeController extends Controller
{
    public function index()
    {
        try {
            $data = LocationType::get();

            return response()->json([
                'message' => 'Get all location types',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateLocationTypeRequest $request)
    {
        try {
            $locationType = LocationType::create($request->validated());

            return response()->json([
                'message' => 'Location type created successfully',
                'data' => $locationType
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $locationType = LocationType::query()->where('id', $id)
                ->first();

            if (empty($locationType)) {
                return response()->json([
                    'message' => 'Location type not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular location type',
                'data' => $locationType
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateLocationTypeRequest $request, $id)
    {
        try {
            $locationType = LocationType::query()->where('id', $id)
                ->first();

            if (empty($locationType)) {
                return response()->json([
                    'message' => 'Location type not found'
                ], 422);
            }

            $locationType->update($request->validated());

            return response()->json([
                'message' => 'Location type updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
