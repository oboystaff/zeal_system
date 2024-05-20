<?php

namespace App\Http\Controllers\Web\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function operational(Request $request)
    {
        if (!auth()->user()->can('dashboards.operational')) {
            abort(403, 'Unauthorized action.');
        }

        $weeklyPickup = Pickup::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->count('*');

        $monthlyPickup = Pickup::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->count('*');

        $yearlyPickup = Pickup::orderBy('created_at', 'DESC')
            ->when(!empty($request->user()->site_id), function ($query) use ($request) {
                $query->where('site_id', $request->user()->site_id);
            })
            ->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])
            ->count('*');

        $data = [
            'weeklyPickup' => isset($weeklyPickup) ? $weeklyPickup : 0,
            'monthlyPickup' => isset($monthlyPickup) ? $monthlyPickup : 0,
            'yearlyPickup' => isset($yearlyPickup) ? $yearlyPickup : 0
        ];

        return view('dashboard.operational')->with([
            'data' => $data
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
