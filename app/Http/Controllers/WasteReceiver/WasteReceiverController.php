<?php

namespace App\Http\Controllers\WasteReceiver;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteReceiver\CreateWasteReceiverRequest;
use App\Http\Requests\WasteReceiver\UpdateWasteReceiverRequest;
use App\Models\WasteReceiver;
use App\Models\WasteGenerator;
use App\Models\Pickup;
use App\Models\Schedule;
use Illuminate\Support\Facades\File as FileDelete;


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
            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteReceiver::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/receiver');
                $image->move($pictureDestinationPath, $image_name);
            }

            if (!empty($request->pickup_id)) {
                $wasteTypeIds = $request->validated('waste_type_id');
                $locationTypeIds = $request->validated('location_type_id');

                if (is_array($wasteTypeIds)) {
                    $wasteTypeIds = array_values($wasteTypeIds);
                }

                if (is_array($locationTypeIds)) {
                    $locationTypeIds = array_values($locationTypeIds);
                }

                if (is_array($wasteTypeIds) && is_array($locationTypeIds) && count($wasteTypeIds) !== count($locationTypeIds)) {
                    return response()->json([
                        'message' => 'Waste type IDs and location type IDs must have the same number of items'
                    ], 422);
                }

                $smsPickup = null;
                foreach ($request->pickup_id as $pickup) {
                    $pickup = Pickup::where('pickup_id', $pickup)->first();
                    //$smsPickup = $pickup;

                    if (empty($pickup)) {
                        return response()->json([
                            'message' => 'No schedule found for this pickup'
                        ], 422);
                    }

                    $wasteCount = is_array($wasteTypeIds) ? count($wasteTypeIds) : 1;

                    for ($i = 0; $i < $wasteCount; $i++) {
                        $wasteTypeId = is_array($wasteTypeIds) ? $wasteTypeIds[$i] : $request->validated('waste_type_id');
                        $locationTypeId = is_array($locationTypeIds) ? $locationTypeIds[$i] : $request->validated('location_type_id');

                        $existingReceiver = WasteReceiver::where('pickup_id', $pickup->pickup_id)
                            ->where('waste_type_id', $wasteTypeId)
                            ->where('location_type_id', $locationTypeId)
                            ->first();

                        if (!empty($existingReceiver)) {
                            return response()->json([
                                'message' => 'Pickup already exists for this schedule with the same waste type and location type'
                            ], 422);
                        }
                    }

                    for ($i = 0; $i < $wasteCount; $i++) {
                        $wasteTypeId = is_array($wasteTypeIds) ? $wasteTypeIds[$i] : $request->validated('waste_type_id');
                        $locationTypeId = is_array($locationTypeIds) ? $locationTypeIds[$i] : $request->validated('location_type_id');

                        $wasteReceiver = WasteReceiver::create([
                            'pickup_id' => $pickup->pickup_id,
                            'waste_type_id' => $wasteTypeId,
                            'location_type_id' => $locationTypeId,
                            'accuracy_decleration' => $request->validated('accuracy_decleration'),
                            'comments' => $request->validated('comments'),
                            'received_by' => $request->user()->id,
                            'signature' => $image_name ?? null
                        ]);
                    }

                    $wasteGeneratorsCount = WasteGenerator::where('pickup_id', $pickup->pickup_id)
                        ->distinct('waste_type_id')
                        ->count('waste_type_id');

                    $wasteReceiversCount = WasteReceiver::where('pickup_id', $pickup->pickup_id)
                        ->distinct('waste_type_id')
                        ->count('waste_type_id');

                    $status = ($wasteReceiversCount >= $wasteGeneratorsCount) ? 'Received' : 'Partial Received';

                    $customerSchedule = Schedule::where('schedule_id', $pickup->schedule_id)
                        ->where('customer_id', $pickup->customer_id)
                        ->first();

                    $customerSchedule->update([
                        'status' => $status
                    ]);
                }
            }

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
            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteReceiver::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/receiver');
                $image->move($pictureDestinationPath, $image_name);
            }

            $wasteReceiver = WasteReceiver::with(['pickup.schedule', 'receivedBy', 'locationType'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteReceiver)) {
                return response()->json([
                    'message' => 'Waste Receiver not found'
                ], 422);
            }

            if ($request->hasFile('signature')) {
                $image_path = storage_path() . '/app/public/images/receiver/' . $wasteReceiver->signature;
                FileDelete::delete($image_path);
            }

            $data = $request->validated();
            $data['signature'] = $image_name ?? $wasteReceiver->signature;

            $wasteReceiver->update($data);

            return response()->json([
                'message' => 'Waste receiver updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
