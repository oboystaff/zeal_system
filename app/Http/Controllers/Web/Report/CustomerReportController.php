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
            }

            return view('reports.customer-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
