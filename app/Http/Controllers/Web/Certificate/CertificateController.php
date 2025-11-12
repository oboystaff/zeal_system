<?php

namespace App\Http\Controllers\Web\Certificate;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Site;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use DateTime;


class CertificateController extends Controller
{
    public function index()
    {
        $companies = Customer::orderBy('name', 'ASC')->get();

        return view('certificates.index', compact('companies'));
    }

    public function getCertificates(Request $request)
    {
        $month = $request->month;
        $company = $request->company;

        if (!$month && !$company) {
            return response()->json(['data' => []]);
        }

        $data = DB::table('waste_generators as wg')
            ->join('pickups as p', 'wg.pickup_id', '=', 'p.pickup_id')
            ->join('waste_types as wt', 'wg.waste_type_id', '=', 'wt.id')
            ->join('customers as c', 'p.customer_id', '=', 'c.customer_id')
            ->join('location_types as lt', 'wg.disposition_location_id', '=', 'lt.id')
            ->select(
                'c.name as company_name',
                'wt.name as waste_type',
                'lt.name as treatment_option',
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'kg' THEN wg.waste_received ELSE 0 END) as total_kg"),
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'm3' THEN wg.waste_received ELSE 0 END) as total_m3")
            )
            ->when($month, function ($query, $month) {
                $query->whereMonth('p.created_at', $month);
            })
            ->when($company, function ($query, $company) {
                $query->where('p.customer_id', $company);
            })
            ->groupBy('c.name', 'wt.name', 'lt.name')
            ->orderBy('c.name')
            ->get();

        return response()->json(['data' => $data]);
    }

    public function print(Request $request)
    {
        $month = $request->month;
        $company = $request->company;

        $data = DB::table('waste_generators as wg')
            ->join('pickups as p', 'wg.pickup_id', '=', 'p.pickup_id')
            ->join('waste_types as wt', 'wg.waste_type_id', '=', 'wt.id')
            ->join('customers as c', 'p.customer_id', '=', 'c.customer_id')
            ->join('location_types as lt', 'wg.disposition_location_id', '=', 'lt.id')
            ->select(
                'c.name as company_name',
                'wt.name as waste_type',
                'lt.name as treatment_option',
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'kg' THEN wg.waste_received ELSE 0 END) as total_kg"),
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'm3' THEN wg.waste_received ELSE 0 END) as total_m3")
            )
            ->groupBy('c.name', 'wt.name', 'lt.name')
            ->orderBy('c.name')
            ->whereMonth('p.created_at', $month)
            ->where('p.customer_id', $company)
            ->get();

        $companyName = optional($data->first())->company_name;
        $monthName = DateTime::createFromFormat('!m', $month)->format('F');
        $company = Customer::where('customer_id', $company)->first();
        $site = Site::where('company_id', optional($company)->id)->value('name');

        return view('certificates.certificate', compact('data', 'companyName', 'monthName', 'site'));
    }
}
