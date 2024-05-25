<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerReportController extends Controller
{
    public function index(Request $request)
    {
        try {

            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {

                if ($request->report_type == 1) {
                    $data = Customer::with(['createdBy'])
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->get();


                    return datatables()->of($data)
                        ->addIndexColumn()
                        ->editColumn('recorded_by', function (Customer $customer) {
                            return $customer->createdBy->name ?? '';
                        })
                        ->editColumn('created_at', function (Customer $customer) {
                            return $customer->created_at;
                        })
                        ->make(true);
                } else {
                    $customerTotal = Customer::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('customers.status', $request->status);
                        })
                        ->count();

                    $data = Customer::query()
                        ->selectRaw('status as customer_status, count(*) as customer_number, count(*) / ? * 100 as percentage', [$customerTotal])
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

            return view('reports.customer-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function graph(Request $request)
    {
        try {
            $customerTotal = Customer::query()
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('customers.status', $request->status);
                })
                ->count();

            $data = Customer::query()
                ->selectRaw('status as customer_status, count(*) as customer_number, count(*) / ? * 100 as percentage', [$customerTotal])
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->status !== 'null' && $request->status !== null), function ($query) use ($request) {
                    $query->where('customers.status', $request->status);
                })
                ->groupBy('customers.status')
                ->get();

            $labels = [];
            $graphData = [];

            foreach ($data as $item) {
                array_push($labels, $item->customer_status);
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
