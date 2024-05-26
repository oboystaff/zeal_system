<?php

namespace App\Http\Controllers\Web\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Pickup;
use App\Models\Schedule;
use App\Models\WasteGenerator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function operational(Request $request)
    {
        if (!auth()->user()->can('dashboards.operational')) {
            abort(403, 'Unauthorized action.');
        }

        $schedules = Schedule::orderBy('created_at', 'DESC')->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->whereIn('status', ['Pending', 'Picked'])->get();

        $weeklyPickup = Pickup::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->whereHas('schedule', function ($qry) {
                $qry->whereNotIn('status', ['Pending', 'Picked']);
            })
            ->count();

        $monthlyPickup = Pickup::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->whereHas('schedule', function ($qry) {
                $qry->whereNotIn('status', ['Pending', 'Picked']);
            })
            ->count();

        $yearlyPickup = Pickup::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
            ->whereHas('schedule', function ($qry) {
                $qry->whereNotIn('status', ['Pending', 'Picked']);
            })
            ->count();

        $weeklyPendingPickup = Schedule::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->whereIn('status', ['Pending', 'Picked'])
            ->count();

        $monthlyPendingPickup = Schedule::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->whereIn('status', ['Pending', 'Picked'])
            ->count();

        $yearlyPendingPickup = Schedule::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
            ->whereIn('status', ['Pending', 'Picked'])
            ->count();

        $registeredCustomer = Customer::query()
            ->count();

        $activeCustomer = Customer::query()
            ->where('status', 'Active')
            ->count();

        $inActiveCustomer = Customer::query()
            ->where('status', 'InActive')
            ->count();


        #Line graph data
        $dailyPickupData = Pickup::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->whereHas('schedule', function ($qry) {
                $qry->whereNotIn('status', ['Pending', 'Picked']);
            })
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $monthlyPickupData = Pickup::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereYear('created_at', Carbon::now()->year)
            ->whereHas('schedule', function ($qry) {
                $qry->whereNotIn('status', ['Pending', 'Picked']);
            })
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->get();

        // Format the data for Chart.js
        $formattedData = $monthlyPickupData->mapWithKeys(function ($item) {
            return [Carbon::create()->month($item->month)->format('F') => $item->total];
        });

        //Pie chart data
        //Daily kg and m3
        $overallTotalWasteKg = WasteGenerator::query()
            ->where('waste_received_unit', 'kg')
            ->whereDate('created_at', Carbon::today())
            ->sum('waste_received');

        $wasteReceivedKg = WasteGenerator::query()
            ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
            COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteKg])
            ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
            ->where('waste_received_unit', 'kg')
            ->whereDate('waste_generators.created_at', Carbon::today())
            ->groupBy('waste_types.name')
            ->get();


        $overallTotalWasteM3 = WasteGenerator::query()
            ->where('waste_received_unit', 'm3')
            ->whereDate('created_at', Carbon::today())
            ->sum('waste_received');

        $wasteReceivedM3 = WasteGenerator::query()
            ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
            COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteM3])
            ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
            ->where('waste_received_unit', 'm3')
            ->whereDate('waste_generators.created_at', Carbon::today())
            ->groupBy('waste_types.name')
            ->get();

        //Monthly kg and m3
        $overallTotalWasteKgMonthly = WasteGenerator::query()
            ->where('waste_received_unit', 'kg')
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('waste_received');

        $wasteReceivedKgMonthly = WasteGenerator::query()
            ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
            COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteKgMonthly])
            ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
            ->where('waste_received_unit', 'kg')
            ->whereBetween('waste_generators.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->groupBy('waste_types.name')
            ->get();


        $overallTotalWasteM3Monthly = WasteGenerator::query()
            ->where('waste_received_unit', 'm3')
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('waste_received');

        $wasteReceivedM3Monthly = WasteGenerator::query()
            ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
            COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteM3Monthly])
            ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
            ->where('waste_received_unit', 'm3')
            ->whereBetween('waste_generators.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->groupBy('waste_types.name')
            ->get();

        //Yearly kg and m3
        $overallTotalWasteKgYearly = WasteGenerator::query()
            ->where('waste_received_unit', 'kg')
            ->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
            ->sum('waste_received');

        $wasteReceivedKgYearly = WasteGenerator::query()
            ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
            COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteKgYearly])
            ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
            ->where('waste_received_unit', 'kg')
            ->whereBetween('waste_generators.created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
            ->groupBy('waste_types.name')
            ->get();


        $overallTotalWasteM3Yearly = WasteGenerator::query()
            ->where('waste_received_unit', 'm3')
            ->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
            ->sum('waste_received');

        $wasteReceivedM3Yearly = WasteGenerator::query()
            ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
            COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteM3Yearly])
            ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
            ->where('waste_received_unit', 'm3')
            ->whereBetween('waste_generators.created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
            ->groupBy('waste_types.name')
            ->get();


        $data = [
            'weeklyPickup' => isset($weeklyPickup) ? $weeklyPickup : 0,
            'monthlyPickup' => isset($monthlyPickup) ? $monthlyPickup : 0,
            'yearlyPickup' => isset($yearlyPickup) ? $yearlyPickup : 0,
            'weeklyPendingPickup' => isset($weeklyPendingPickup) ? $weeklyPendingPickup : 0,
            'monthlyPendingPickup' => isset($monthlyPendingPickup) ? $monthlyPendingPickup : 0,
            'yearlyPendingPickup' => isset($yearlyPendingPickup) ? $yearlyPendingPickup : 0,
            'registeredCustomer' => isset($registeredCustomer) ? $registeredCustomer : 0,
            'activeCustomer' => isset($activeCustomer) ? $activeCustomer : 0,
            'inActiveCustomer' => isset($inActiveCustomer) ? $inActiveCustomer : 0,
            'dailyPickupData' => isset($dailyPickupData) ? $dailyPickupData : 0,
            'formattedData' => isset($formattedData) ? $formattedData : 0,
            'wasteReceivedKg' => isset($wasteReceivedKg) ? $wasteReceivedKg : 0,
            'wasteReceivedM3' => isset($wasteReceivedM3) ? $wasteReceivedM3 : 0,
            'wasteReceivedKgMonthly' => isset($wasteReceivedKgMonthly) ? $wasteReceivedKgMonthly : 0,
            'wasteReceivedM3Monthly' => isset($wasteReceivedM3Monthly) ? $wasteReceivedM3Monthly : 0,
            'wasteReceivedKgYearly' => isset($wasteReceivedKgYearly) ? $wasteReceivedKgYearly : 0,
            'wasteReceivedM3Yearly' => isset($wasteReceivedM3Yearly) ? $wasteReceivedM3Yearly : 0
        ];

        return view('dashboard.operational')->with([
            'data' => $data,
            'schedules'=>$schedules
        ]);
    }

    public function summary(Request $request)
    {
        if (!auth()->user()->can('dashboards.operational')) {
            abort(403, 'Unauthorized action.');
        }

        $pickups = Pickup::query()
            ->selectRaw('wt.name as waste_type, SUM(CASE WHEN wg.waste_received_unit = "kg" THEN wg.waste_received ELSE 0 END) as total_kg,
            SUM(CASE WHEN wg.waste_received_unit = "m3" THEN wg.waste_received ELSE 0 END) as total_m3,
            SUM(wg.waste_received_pcs) as total_pcs')
            ->leftJoin('waste_generators as wg', 'pickups.pickup_id', 'wg.pickup_id')
            ->leftJoin('waste_types as wt', 'wg.waste_type_id', 'wt.id')
            ->when($request->display == "weekly", function ($query) {
                $query->whereBetween('wg.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            })
            ->when($request->display == "monthly", function ($query) {
                $query->whereBetween('wg.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
            })
            ->when($request->display == "yearly", function ($query) {
                $query->whereBetween('wg.created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()]);
            })
            ->groupBy('wg.waste_type_id')
            ->get();

        return view('dashboard.summary')->with([
            'pickups' => $pickups
        ]);
    }
}
