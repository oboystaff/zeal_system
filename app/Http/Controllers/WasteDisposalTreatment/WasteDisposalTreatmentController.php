<?php

namespace App\Http\Controllers\WasteDisposalTreatment;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteDisposalTreatment\CreateWasteDisposalTreatmentRequest;
use App\Http\Requests\WasteDisposalTreatment\UpdateWasteDisposalTreatmentRequest;
use App\Models\LocationType;
use App\Models\WasteDisposalTreatment;
use Illuminate\Http\Request;
use App\Models\Pickup;
use App\Models\Schedule;


class WasteDisposalTreatmentController extends Controller
{
    public function index()
    {
        try {
            $data = WasteDisposalTreatment::with(['pickup.schedule', 'location', 'authorizedBy'])->get();

            return response()->json([
                'message' => 'Get all waste disposals/treatments',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateWasteDisposalTreatmentRequest $request)
    {
        try {
            $data = $request->validated();
            $pickupExist = WasteDisposalTreatment::where('pickup_id', $request->validated('pickup_id'))->first();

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

            $disposalSite = LocationType::where('id', $request->validated('location_type_id'))
                ->where('name', 'like', '%disposal%')
                ->orWhere('id', $request->validated('location_type_id'))
                ->where('name', 'like', '%Disposal%')
                ->first();

            if (!empty($disposalSite)) {
                if (empty($request->validated('authorized_by'))) {
                    return response()->json([
                        'message' => 'Enter value for authrized by'
                    ], 422);
                }

                if (empty($request->validated('quantity_disposed'))) {
                    return response()->json([
                        'message' => 'Enter value for quantity disposed'
                    ], 422);
                }
            } else {
                unset($data['authorized_by']);
                unset($data['quantity_disposed']);
            }

            $wasteDisposalTreatment = WasteDisposalTreatment::create($data);

            if (!empty($disposalSite)) {
                $customerSchedule->update([
                    'status' => 'Disposed'
                ]);
            } else {
                $customerSchedule->update([
                    'status' => 'Treated'
                ]);
            }

            return response()->json([
                'message' => 'Waste disposal/treatment created successfully',
                'data' => $wasteDisposalTreatment
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $wasteDisposalTreatment = WasteDisposalTreatment::with(['pickup.schedule', 'location', 'authorizedBy'])
                ->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteDisposalTreatment)) {
                return response()->json([
                    'message' => 'Waste Disposal/Treatment not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular waste Disposal/Treatment',
                'data' => $wasteDisposalTreatment
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateWasteDisposalTreatmentRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $wasteDisposalTreatment = WasteDisposalTreatment::with(['pickup.schedule', 'location', 'authorizedBy'])
                ->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteDisposalTreatment)) {
                return response()->json([
                    'message' => 'Waste Disposal/Treatment not found'
                ], 422);
            }

            $disposalSite = LocationType::where('id', $request->validated('location_type_id'))
                ->where('name', 'like', '%disposal%')
                ->orWhere('id', $request->validated('location_type_id'))
                ->where('name', 'like', '%Disposal%')
                ->first();

            if (empty($disposalSite)) {
                unset($data['authorized_by']);
                unset($data['quantity_disposed']);
            }

            $wasteDisposalTreatment->update($data);

            return response()->json([
                'message' => 'Waste Disposal/Treatment updated successfully',
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
