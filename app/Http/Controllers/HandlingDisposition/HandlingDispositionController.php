<?php

namespace App\Http\Controllers\HandlingDisposition;

use App\Http\Controllers\Controller;
use App\Http\Requests\HandlingDisposition\CreateHandlingDispositionRequest;
use App\Http\Requests\HandlingDisposition\UpdateHandlingDispositionRequest;
use App\Models\HandlingDisposition;
use Illuminate\Http\Request;

class HandlingDispositionController extends Controller
{
    public function index()
    {
        try {
            $data = HandlingDisposition::get();

            return response()->json([
                'message' => 'Get all handling dispositions',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateHandlingDispositionRequest $request)
    {
        try {
            $handlingDisposition = HandlingDisposition::create($request->validated());

            return response()->json([
                'message' => 'Handling Disposition created successfully',
                'data' => $handlingDisposition
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $handlingDisposition = HandlingDisposition::query()->where('id', $id)
                ->first();

            if (empty($handlingDisposition)) {
                return response()->json([
                    'message' => 'Handling disposition not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular handling disposition',
                'data' => $handlingDisposition
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateHandlingDispositionRequest $request, $id)
    {
        try {
            $handlingDisposition = HandlingDisposition::query()->where('id', $id)
                ->first();

            if (empty($handlingDisposition)) {
                return response()->json([
                    'message' => 'Handling disposition not found'
                ], 422);
            }

            $handlingDisposition->update($request->validated());

            return response()->json([
                'message' => 'Handling disposition updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
