<?php

namespace App\Http\Controllers\Web\Schedule;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Schedule\CreateScheduleRequest;
use App\Http\Requests\Web\Schedule\UpdateScheduleRequest;
use App\Models\Customer;
use App\Models\Schedule;
use App\Models\Site;
use App\Models\WasteType;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Carbon\Carbon;


class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('schedules.view')) {
            abort(403, 'Unauthorized action.');
        }

        $schedules = Schedule::orderBy('created_at', 'DESC')
            ->when($request->display == 'weekly', function ($query) {
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->whereIn('status', ['Pending', 'Picked']);
            })
            ->when($request->display == 'monthly', function ($query) {
                $query->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->whereIn('status', ['Pending', 'Picked']);
            })
            ->when($request->display == 'yearly', function ($query) {
                $query->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
                    ->whereIn('status', ['Pending', 'Picked']);
            })
            ->get();

        return view('schedules.index')->with([
            'schedules' => $schedules
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('schedules.create')) {
            abort(403, 'Unauthorized action.');
        }

        $sites = Site::get();
        $wasteTypes = WasteType::get();
        $drivers = Driver::get();
        $vehicles = Vehicle::get();
        $customers = Customer::select('name', 'customer_id')->get();

        return view('schedules.create')->with([
            'sites' => $sites,
            'wasteTypes' => $wasteTypes,
            'drivers' => $drivers,
            'vehicles' => $vehicles,
            'customers' => $customers
        ]);
    }

    public function store(CreateScheduleRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;
            $data['schedule_date'] = $data['schedule_date'] . " " . $data['schedule_time'] . ":00";
            unset($data['schedule_time']);

            Schedule::create($data);

            return redirect()->route('schedules.index')->with('status', 'Pickup schedule created successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function show(Schedule $schedule)
    {
        return view('schedules.show')->with([
            'schedule' => $schedule
        ]);
    }

    public function edit(Schedule $schedule)
    {

        if (!auth()->user()->can('schedules.update')) {
            abort(403, 'Unauthorized action.');
        }


        $sites = Site::get();
        $wasteTypes = WasteType::get();
        $drivers = Driver::get();
        $vehicles = Vehicle::get();
        $customers = Customer::pluck('customer_id');
        $scheduleDate = explode(" ", $schedule->schedule_date);

        return view('schedules.edit')->with([
            'schedule' => $schedule,
            'sites' => $sites,
            'wasteTypes' => $wasteTypes,
            'drivers' => $drivers,
            'vehicles' => $vehicles,
            'customers' => $customers,
            'scheduleDate' => $scheduleDate
        ]);
    }

    public function update(UpdateScheduleRequest $request, Schedule $schedule)
    {
        try {
            $data = $request->validated();
            $data['schedule_date'] = $data['schedule_date'] . " " . $data['schedule_time'] . ":00";
            unset($data['schedule_time']);

            $schedule->update($data);

            return redirect()->route('schedules.index')->with('status', 'Pickup schedule updated successfully.');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function fetchCustomer(Request $request)
    {
        try {
            $customer = Customer::where('customer_id', $request->customer_id)->first();

            return response()->json([
                'message' => $customer
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
