<?php

namespace App\Http\Controllers\Pickup;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pickup\CreatePickupRequest;
use App\Http\Requests\Pickup\UpdatePickupRequest;
use App\Models\Pickup;
use App\Models\Schedule;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function index()
    {
        try {
            $data = Pickup::with(['customer', 'schedule', 'createdBy'])
                ->get();

            return response()->json([
                'message' => 'Get all pickups',
                'data' => $data
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function store(CreatePickupRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;

            $scheduleExist = Pickup::where('schedule_id', $data['schedule_id'])->first();

            if (!empty($scheduleExist)) {
                return response()->json([
                    'message' => 'Schedule for this customer already exist'
                ], 422);
            }

            $customerSchedule = Schedule::where('schedule_id', $data['schedule_id'])
                ->where('customer_id', $data['customer_id'])
                ->first();

            if (empty($customerSchedule)) {
                return response()->json([
                    'message' => 'The schedule does not belong to the customer'
                ], 422);
            }

            $customerSchedule->update([
                'status' => 'Picked'
            ]);

            $pickup = Pickup::create($data);

            return response()->json([
                'message' => 'Pickup created successfully',
                'data' => $pickup
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show($id)
    {
        try {
            $pickup = Pickup::with(['customer', 'schedule', 'createdBy'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($pickup)) {
                return response()->json([
                    'message' => 'Pickup not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get particular pickup',
                'data' => $pickup
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function pickupDetails($id)
    {
        try {
            $pickup = Pickup::with([
                'customer', 'schedule', 'createdBy',
                'wasteGenerator', 'wasteTransporter', 'wasteReceiver',
                'wasteDisposalTreatment', 'companyRep'
            ])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->get();

            if (count($pickup) == 0) {
                return response()->json([
                    'message' => 'Pickup not found'
                ], 422);
            }

            return response()->json([
                'message' => 'Get pickup details',
                'data' => $pickup
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function update(UpdatePickupRequest $request, $id)
    {
        try {
            $pickup = Pickup::with(['customer', 'schedule', 'createdBy'])->where('id', $id)
                ->orwhere('pickup_id', $id)
                ->first();

            if (empty($pickup)) {
                return response()->json([
                    'message' => 'Pickup not found'
                ], 422);
            }

            if (!empty($request->validated('customer_id')) && !empty($request->validated('schedule_id'))) {

                $customerSchedule = Schedule::where('schedule_id', $request->validated('schedule_id'))
                    ->where('customer_id', $request->validated('customer_id'))
                    ->first();

                if (empty($customerSchedule)) {
                    return response()->json([
                        'message' => 'The schedule does not belong to the customer'
                    ], 422);
                }
            } else {
                return response()->json([
                    'message' => 'You must provide the customer id and schedule id before you can update the schedule'
                ], 422);
            }

            $pickup->update($request->validated());

            return response()->json([
                'message' => 'Pickup updated successfully'
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
