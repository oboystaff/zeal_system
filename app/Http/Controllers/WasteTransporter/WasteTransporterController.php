<?php

namespace App\Http\Controllers\WasteTransporter;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteTransporter\CreateWasteTrasnporterRequest;
use App\Http\Requests\WasteTransporter\UpdateWasteTrasporterRequest;
use App\Models\Pickup;
use App\Models\WasteTransporter;
use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\File as FileDelete;


class WasteTransporterController extends Controller
{
    public function index()
    {
        try {
            $data = WasteTransporter::with(['pickup.schedule', 'vehicle', 'driver', 'pickup.customer'])
                ->get();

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
            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteTransporter::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/transporter');
                $image->move($pictureDestinationPath, $image_name);
            }

            if (!empty($request->pickup_id)) {
                foreach ($request->pickup_id as $pickup) {

                    $pickupExist = WasteTransporter::where('pickup_id', $pickup)->first();

                    if (!empty($pickupExist)) {
                        return response()->json([
                            'message' => 'Pickup already exist for this schedule'
                        ], 422);
                    }

                    $wasteTransporter = WasteTransporter::create([
                        'pickup_id' => $pickup,
                        'vehicle_id' => $request->validated('vehicle_id'),
                        'driver_id' => $request->validated('driver_id'),
                        'transporter_id' => $request->validated('transporter_id'),
                        'accuracy_decleration' => $request->validated('accuracy_decleration'),
                        'comments' => $request->validated('comments'),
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

                    $customerSchedule->update([
                        'status' => 'Transported'
                    ]);
                }
            }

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
            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteTransporter::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/transporter');
                $image->move($pictureDestinationPath, $image_name);
            }

            $wasteTransporter = WasteTransporter::with(['pickup.schedule', 'vehicle', 'driver'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteTransporter)) {
                return response()->json([
                    'message' => 'Waste transporter not found'
                ], 422);
            }

            if ($request->hasFile('signature')) {
                $image_path = storage_path() . '/app/public/images/transporter/' . $wasteTransporter->signature;
                FileDelete::delete($image_path);
            }

            $data = $request->validated();
            $data['signature'] = $image_name ?? $wasteTransporter->signature;

            if (isset($data['transporter_id'])) {
                $data['driver_id'] = null;
                $data['vehicle_id'] = null;
            }

            $wasteTransporter->update($data);

            return response()->json([
                'message' => 'Waste transporter updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
