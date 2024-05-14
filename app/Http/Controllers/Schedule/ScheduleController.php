<?php

namespace App\Http\Controllers\Schedule;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\CreateScheduleRequest;
use App\Http\Requests\Schedule\UpdateScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        try {
            $data = Schedule::with([
                'customer', 'site', 'wasteType',
                'createdBy', 'assignedVehicle', 'pickup.wasteGenerator', 'pickup.wasteTransporter', 'pickup.wasteReceiver',
                'pickup.wasteDisposalTreatment'
            ])
                ->get();

            return response()->json([
                'message' => 'Get all schedules',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreateScheduleRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $customerSchedule = Schedule::where('customer_id', $data['customer_id'])
                ->where('status', 'Pending')
                ->latest('created_at')
                ->first();

            if (!empty($customerSchedule)) {
                return response()->json([
                    'message' => 'You cannot scheule a waste pickup for a pending request'
                ], 422);
            }

            $schedule = Schedule::create($data);

            return response()->json([
                'message' => 'Schedule created successfully',
                'data' => $schedule
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $schedule = Schedule::with([
                'customer', 'site', 'wasteType',
                'createdBy', 'assignedVehicle', 'pickup.wasteGenerator', 'pickup.wasteTransporter', 'pickup.wasteReceiver',
                'pickup.wasteDisposalTreatment'
            ])
                ->where('id', $id)
                ->first();

            if (empty($schedule)) {
                return response()->json([
                    'message' => 'Schedule not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular schedule',
                'data' => $schedule
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdateScheduleRequest $request, $id)
    {
        try {
            $schedule = Schedule::with(['customer', 'site', 'wasteType', 'createdBy', 'assignedVehicle'])
                ->where('id', $id)
                ->first();

            if (empty($schedule)) {
                return response()->json([
                    'message' => 'Schedule not found'
                ], 422);
            }

            $schedule->update($request->validated());

            return response()->json([
                'message' => 'Schedule updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
