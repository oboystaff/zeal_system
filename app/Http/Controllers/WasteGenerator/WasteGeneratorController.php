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
            if (!empty($request->waste_type_id)) {
                $data = $request->validated();
                $count = count($data['waste_type_id']);
                for ($i = 0; $i < $count; $i++) {
                    $pickupExist = WasteGenerator::where('pickup_id', $data['pickup_id'])
                        ->where('waste_type_id', $data['waste_type_id'][$i])
                        ->first();
                    if (!empty($pickupExist)) {
                        return response()->json([
                            'message' => 'Pickup already exist for this schedule'
                        ], 422);
                    }

                    $containerNumber = is_array($data['container_number'])
                        ? ($data['container_number'][$i] ?? null)
                        : $data['container_number'] ?? null;

                    $opContainerNumber = is_array($data['op_container_number'])
                        ? ($data['op_container_number'][$i] ?? null)
                        : $data['op_container_number'] ?? null;

                    $wasteGenerator = WasteGenerator::create([
                        'pickup_id' => $data['pickup_id'] ?? null,
                        'waste_type_id' => $data['waste_type_id'][$i] ?? null,
                        'container_number' => $containerNumber,
                        'epa_waste_code' => $data['epa_waste_code'][$i] ?? null,
                        'hazard_class_id' => $data['hazard_class_id'][$i] ?? null,
                        'waste_received' => $data['waste_received'][$i] ?? null,
                        'waste_received_unit' => $data['waste_received_unit'][$i] ?? null,
                        'waste_received_pcs' => $data['waste_received_pcs'][$i] ?? null,
                        'op_container_number' => $opContainerNumber,
                        'op_waste_received' => $data['op_waste_received'][$i] ?? null,
                        'op_waste_received_unit' => $data['op_waste_received_unit'][$i] ?? null,
                        'op_waste_received_pcs' => $data['op_waste_received_pcs'][$i] ?? null,
                        'handling_disposition_id' => $data['handling_disposition_id'][$i] ?? null,
                        'disposition_location_id' => $data['disposition_location_id'][$i] ?? null
                    ]);
                }
            }
            return response()->json([
                'message' => 'Waste generator created successfully',
                'data' => 'Number of waste generators pushed ' . ($count ?? 0)
            ]);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'An error occurred: ' . $ex->getMessage()
            ], 500);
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
