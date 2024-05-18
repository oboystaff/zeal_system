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
            }

            return view('reports.vehicle-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
