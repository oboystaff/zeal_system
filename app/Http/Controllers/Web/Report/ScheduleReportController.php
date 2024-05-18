<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {
                $data = Schedule::query()
                    ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                        $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                    })
                    ->when($request->filled('status'), function ($query) use ($request) {
                        $query->where('status', $request->status);
                    })
                    ->get();


                return datatables()->of($data)
                    ->addIndexColumn()
                    ->editColumn('created_by', function (Schedule $schedule) {
                        return $schedule->createdBy->name ?? '';
                    })
                    ->editColumn('name', function (Schedule $schedule) {
                        return $schedule->customer->name ?? '';
                    })
                    ->editColumn('site', function (Schedule $schedule) {
                        return $schedule->site->name ?? '';
                    })
                    ->editColumn('assigned_driver', function (Schedule $schedule) {
                        return $schedule->assignedDriver->name ?? '';
                    })
                    ->editColumn('serviced_date', function (Schedule $schedule) {
                        return $schedule->pickup->wasteDisposalTreatment->created_at ?? 'N/A';
                    })
                    ->editColumn('created_at', function (Schedule $schedule) {
                        return $schedule->created_at;
                    })
                    ->make(true);
            }

            return view('reports.schedule-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
