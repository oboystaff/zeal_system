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
use Illuminate\Support\Facades\File as FileDelete;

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
            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteDisposalTreatment::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/disposalTreatment');
                $image->move($pictureDestinationPath, $image_name);
            }

            if (!empty($request->pickup_id)) {
                $data = $request->validated();

                foreach ($request->pickup_id as $pickup) {

                    $pickupExist = WasteDisposalTreatment::where('pickup_id', $pickup)->first();

                    if (!empty($pickupExist)) {
                        return response()->json([
                            'message' => 'Pickup already exist for this schedule'
                        ], 422);
                    }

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

                    $wasteDisposalTreatment = WasteDisposalTreatment::create([
                        'pickup_id' => $pickup,
                        'location_type_id' => $data['location_type_id'],
                        'authorized_by' => $data['authorized_by'] ?? null,
                        'quantity_disposed' => $data['quantity_disposed'] ?? null,
                        'signature' => $image_name ?? null
                    ]);

                    $pickup = Pickup::where('pickup_id', $pickup)->first();

                    if (empty($pickup)) {
                        return response()->json([
                            'message' => 'No schedule found for this pickup'
                        ], 422);
                    }

                    $customerSchedule = Schedule::where('schedule_id', $pickup->schedule_id)
                        ->where('customer_id', $pickup->customer_id)
                        ->first();

                    if (!empty($disposalSite)) {
                        $customerSchedule->update([
                            'status' => 'Disposed'
                        ]);
                    } else {
                        $customerSchedule->update([
                            'status' => 'Treated'
                        ]);
                    }
                }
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
            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteDisposalTreatment::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/disposalTreatment');
                $image->move($pictureDestinationPath, $image_name);
            }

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

            if ($request->hasFile('signature')) {
                $image_path = storage_path() . '/app/public/images/disposalTreatment/' . $wasteDisposalTreatment->signature;
                FileDelete::delete($image_path);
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

            $data['signature'] = $image_name ?? $wasteDisposalTreatment->signature;
            $wasteDisposalTreatment->update($data);

            return response()->json([
                'message' => 'Waste Disposal/Treatment updated successfully',
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
