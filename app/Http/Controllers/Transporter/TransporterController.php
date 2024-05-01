<?php

namespace App\Http\Controllers\Transporter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transporter\CreateTransporterRequest;
use App\Http\Requests\Transporter\UpdateTransporterRequest;
use App\Models\Transporter;
use Illuminate\Http\Request;

class TransporterController extends Controller
{
    public function index()
    {
        try {
            $data = Transporter::with(['createdBy'])->get();

            return response()->json([
                'message' => 'Get all transporters',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateTransporterRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $transporter = Transporter::create($data);

            return response()->json([
                'message' => 'Transporter created successfully',
                'data' => $transporter
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $transporter = Transporter::with(['createdBy'])->where('id', $id)
                ->orwhere('transporter_id', $id)
                ->first();

            if (empty($transporter)) {
                return response()->json([
                    'message' => 'Transporter not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular transporter',
                'data' => $transporter
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateTransporterRequest $request, $id)
    {
        try {
            $transporter = Transporter::with(['createdBy'])->where('id', $id)
                ->orwhere('transporter_id', $id)
                ->first();

            if (empty($transporter)) {
                return response()->json([
                    'message' => 'Transporter not found'
                ], 422);
            }

            $transporter->update($request->validated());

            return response()->json([
                'message' => 'Transporter created successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
