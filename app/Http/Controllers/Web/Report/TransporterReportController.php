<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\Transporter;
use Illuminate\Http\Request;

class TransporterReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {

                if ($request->report_type == 1) {
                    $data = Transporter::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->get();


                    return datatables()->of($data)
                        ->addIndexColumn()
                        ->editColumn('created_by', function (Transporter $transporter) {
                            return $transporter->createdBy->name ?? '';
                        })
                        ->editColumn('created_at', function (Transporter $transporter) {
                            return $transporter->created_at;
                        })
                        ->make(true);
                } else {
                    $transporterTotal = Transporter::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->count();

                    $data = Transporter::query()
                        ->selectRaw('status as transporter_status, count(*) as transporter_number, count(*) / ? * 100 as percentage', [$transporterTotal])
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

            return view('reports.transporter-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function graph(Request $request)
    {
        try {
            $transporterTotal = Transporter::query()
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('status', $request->status);
                })
                ->count();

            $data = Transporter::query()
                ->selectRaw('status as transporter_status, count(*) as transporter_number, count(*) / ? * 100 as percentage', [$transporterTotal])
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('status', $request->status);
                })
                ->groupBy('status')
                ->get();

            $labels = [];
            $graphData = [];

            foreach ($data as $item) {
                array_push($labels, $item->transporter_status);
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
