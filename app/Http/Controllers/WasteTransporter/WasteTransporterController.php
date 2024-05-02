<?php

namespace App\Http\Controllers\WasteTransporter;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteTransporter\CreateWasteTrasnporterRequest;
use App\Http\Requests\WasteTransporter\UpdateWasteTrasporterRequest;
use App\Models\Pickup;
use App\Models\WasteTransporter;
use Illuminate\Http\Request;
use App\Models\Schedule;


class WasteTransporterController extends Controller
{
    public function index()
    {
        try {
            $data = WasteTransporter::with(['pickup.schedule', 'vehicle', 'driver'])->get();

            return response()->json([
                'message' => 'Get all waste transporters',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateWasteTrasnporterRequest $request)
    {
        try {
            $pickupExist = WasteTransporter::where('pickup_id', $request->validated('pickup_id'))->first();

            if (!empty($pickupExist)) {
                return response()->json([
                    'message' => 'Pickup already exist for this schedule'
                ], 422);
            }

            $pickup = Pickup::where('pickup_id', $request->validated('pickup_id'))->first();

            if (empty($pickup)) {
                return response()->json([
                    'message' => 'No schedule found for this pickup'
                ], 422);
            }

            $customerSchedule = Schedule::where('schedule_id', $pickup->schedule_id)
                ->where('customer_id', $pickup->customer_id)
                ->first();

            $wasteTransporter = WasteTransporter::create($request->validated());

            $customerSchedule->update([
                'status' => 'Transported'
            ]);

            return response()->json([
                'message' => 'Waste transporter created successfully',
                'data' => $wasteTransporter
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $wasteTransporter = WasteTransporter::with(['pickup.schedule', 'vehicle', 'driver'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteTransporter)) {
                return response()->json([
                    'message' => 'Waste transporter not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular waste transporter',
                'data' => $wasteTransporter
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateWasteTrasporterRequest $request, $id)
    {
        try {
            $wasteTransporter = WasteTransporter::with(['pickup.schedule', 'vehicle', 'driver'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteTransporter)) {
                return response()->json([
                    'message' => 'Waste transporter not found'
                ], 422);
            }

            $wasteTransporter->update($request->validated());

            return response()->json([
                'message' => 'Waste transporter updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
