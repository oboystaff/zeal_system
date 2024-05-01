<?php

namespace App\Http\Controllers\WasteReceiver;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteReceiver\CreateWasteReceiverRequest;
use App\Http\Requests\WasteReceiver\UpdateWasteReceiverRequest;
use App\Models\WasteReceiver;
use Illuminate\Http\Request;

class WasteReceiverController extends Controller
{
    public function index()
    {
        try {
            $data = WasteReceiver::with(['pickup.schedule', 'receivedBy', 'locationType'])->get();

            return response()->json([
                'message' => 'Get all waste receivers',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateWasteReceiverRequest $request)
    {
        try {
            $pickupExist = WasteReceiver::where('pickup_id', $request->validated('pickup_id'))->first();

            if (!empty($pickupExist)) {
                return response()->json([
                    'message' => 'Pickup already exist for this schedule'
                ], 422);
            }

            $data = $request->validated();
            $data['received_by'] = $request->user()->id;

            $wasteReceiver = WasteReceiver::create($data);

            return response()->json([
                'message' => 'Waste receiver created successfully',
                'data' => $wasteReceiver
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $wasteReceiver = WasteReceiver::with(['pickup.schedule', 'receivedBy', 'locationType'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteReceiver)) {
                return response()->json([
                    'message' => 'Waste Receiver not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular waste receiver',
                'data' => $wasteReceiver
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateWasteReceiverRequest $request, $id)
    {
        try {
            $wasteReceiver = WasteReceiver::with(['pickup.schedule', 'receivedBy', 'locationType'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteReceiver)) {
                return response()->json([
                    'message' => 'Waste Receiver not found'
                ], 422);
            }

            $wasteReceiver->update($request->validated());

            return response()->json([
                'message' => 'Waste receiver updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
