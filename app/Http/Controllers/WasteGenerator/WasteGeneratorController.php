<?php

namespace App\Http\Controllers\WasteGenerator;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteGenerator\CreateWasteGeneratorRequest;
use App\Http\Requests\WasteGenerator\UpdateWasteGeneratorRequest;
use App\Models\WasteGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File as FileDelete;

class WasteGeneratorController extends Controller
{
    public function index()
    {
        try {
            $data = WasteGenerator::with(['pickup.schedule', 'wasteType', 'hazardClass'])->get();

            return response()->json([
                'message' => 'Get all waste generators',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateWasteGeneratorRequest $request)
    {
        try {
            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteGenerator::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/generator');
                $image->move($pictureDestinationPath, $image_name);
            }

            if (!empty($request->pickup_id)) {
                foreach ($request->pickup_id as $pickup) {

                    $pickupExist = WasteGenerator::where('pickup_id', $pickup)->first();

                    if (!empty($pickupExist)) {
                        return response()->json([
                            'message' => 'Pickup already exist for this schedule'
                        ], 422);
                    }

                    $wasteGenerator = WasteGenerator::create([
                        'pickup_id' => $pickup,
                        'waste_type_id' => $request->validated('waste_type_id'),
                        'container_number' => $request->validated('container_number'),
                        'epa_waste_code' => $request->validated('epa_waste_code'),
                        'hazard_class_id' => $request->validated('hazard_class_id'),
                        'waste_received' => $request->validated('waste_received'),
                        'waste_received_pcs' => $request->validated('waste_received_pcs'),
                        'op_container_number' => $request->validated('op_container_number'),
                        'op_waste_received' => $request->validated('op_waste_received'),
                        'op_waste_received_pcs' => $request->validated('op_waste_received_pcs'),
                        'handling_disposition_id' => $request->validated('handling_disposition_id'),
                        'waste_received_unit' => $request->validated('waste_received_unit'),
                        'op_waste_received_unit' => $request->validated('op_waste_received_unit'),
                        'signature' => $image_name ?? null
                    ]);
                }
            }

            return response()->json([
                'message' => 'Waste generator created successfully',
                'data' => $wasteGenerator
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $wasteGenerator = WasteGenerator::with(['pickup.schedule', 'wasteType', 'hazardClass'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteGenerator)) {
                return response()->json([
                    'message' => 'Waste Generator not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular waste Generator',
                'data' => $wasteGenerator
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateWasteGeneratorRequest $request, $id)
    {
        try {
            $wasteGenerator = WasteGenerator::with(['pickup.schedule', 'wasteType', 'hazardClass'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($wasteGenerator)) {
                return response()->json([
                    'message' => 'Waste Generator not found'
                ], 422);
            }

            if ($request->hasFile('signature')) {
                $image = $request->file('signature');
                $image_name = WasteGenerator::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/generator');
                $image->move($pictureDestinationPath, $image_name);
            }

            if ($request->hasFile('signature')) {
                $image_path = storage_path() . '/app/public/images/generator/' . $wasteGenerator->signature;
                FileDelete::delete($image_path);
            }

            $data = $request->validated();
            $data['signature'] = $image_name ?? $wasteGenerator->signature;

            $wasteGenerator->update($data);

            return response()->json([
                'message' => 'Waste Generator updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
