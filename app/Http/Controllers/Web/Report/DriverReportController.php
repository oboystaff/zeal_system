<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {
                if ($request->report_type == 1) {
                    $data = Driver::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->get();


                    return datatables()->of($data)
                        ->addIndexColumn()
                        ->editColumn('created_at', function (Driver $driver) {
                            return $driver->created_at;
                        })
                        ->make(true);
                } else {
                    $driverTotal = Driver::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->count();

                    $data = Driver::query()
                        ->selectRaw('status as driver_status, count(*) as driver_number, count(*) / ? * 100 as percentage', [$driverTotal])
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
                            return number_format($row->percentage, 2, '.', '');
                        })
                        ->make(true);
                }
            }

            return view('reports.driver-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function graph(Request $request)
    {
        try {
            $driverTotal = Driver::query()
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('drivers.status', $request->status);
                })
                ->count();

            $data = Driver::query()
                ->selectRaw('status as driver_status, count(*) as driver_number, count(*) / ? * 100 as percentage', [$driverTotal])
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('drivers.status', $request->status);
                })
                ->groupBy('drivers.status')
                ->get();

            $labels = [];
            $graphData = [];

            foreach ($data as $item) {
                array_push($labels, $item->driver_status);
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
