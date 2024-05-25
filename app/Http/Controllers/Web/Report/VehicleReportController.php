<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {
                if ($request->report_type == 1) {
                    $data = Vehicle::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->get();


                    return datatables()->of($data)
                        ->addIndexColumn()
                        ->editColumn('created_at', function (Vehicle $vehicle) {
                            return $vehicle->created_at;
                        })
                        ->make(true);
                } else {
                    $vehicleTotal = Vehicle::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('vehicles.status', $request->status);
                        })
                        ->count();

                    $data = Vehicle::query()
                        ->selectRaw('status as vehicle_status, count(*) as vehicle_number,count(*) / ? * 100 as percentage', [$vehicleTotal])
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->groupBy('status')
                        ->get();


                    return datatables()->of($data)
                        ->addIndexColumn()
                        ->editColumn('percentage', function ($row) {
                            return number_format($row->percentage, '2', '.', '');
                        })
                        ->make(true);
                }
            }

            return view('reports.vehicle-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function graph(Request $request)
    {
        try {
            $vehicleTotal = Vehicle::query()
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('vehicles.status', $request->status);
                })
                ->count();

            $data = Vehicle::query()
                ->selectRaw('status as vehicle_status, count(*) as vehicle_number,count(*) / ? * 100 as percentage', [$vehicleTotal])
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('vehicles.status', $request->status);
                })
                ->groupBy('vehicles.status')
                ->get();

            $labels = [];
            $graphData = [];

            foreach ($data as $item) {
                array_push($labels, $item->vehicle_status);
                array_push($graphData, $item->percentage);
            }

            return response()->json([
                'labels' => $labels,
                'data' => $graphData
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
