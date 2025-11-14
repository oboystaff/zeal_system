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
        $sites = Site::orderBy('name', 'ASC')->get();

        return view('certificates.index', compact('companies', 'sites'));
    }

    public function getCertificates(Request $request)
    {
        $month = $request->month;
        $company = $request->company;
        $site = $request->site;

        if (!$month && !$company && !$site) {
            return response()->json(['data' => []]);
        }

        $data = DB::table('waste_generators as wg')
            ->join('pickups as p', 'wg.pickup_id', '=', 'p.pickup_id')
            ->join('schedules as s', 'p.schedule_id', '=', 's.schedule_id')
            ->join('sites as st', 's.site_id', '=', 'st.id')
            ->join('waste_types as wt', 'wg.waste_type_id', '=', 'wt.id')
            ->join('customers as c', 'p.customer_id', '=', 'c.customer_id')
            ->join('handling_dispositions as hd', 'wg.handling_disposition_id', '=', 'hd.id')
            ->select(
                'c.name as company_name',
                'wt.name as waste_type',
                'hd.name as treatment_option',
                'st.name as site_name',
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'kg' THEN wg.waste_received ELSE 0 END) as total_kg"),
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'm3' THEN wg.waste_received ELSE 0 END) as total_m3")
            )
            ->whereMonth('p.created_at', $month)
            ->where('p.customer_id', $company)
            ->where('s.site_id', $site)
            ->groupBy('c.name', 'wt.name', 'hd.name', 'st.name')
            ->orderBy('c.name')
            ->get();

        return response()->json(['data' => $data]);
    }


    public function print(Request $request)
    {
        $month = $request->month;
        $company = $request->company;
        $site = $request->site;

        $data = DB::table('waste_generators as wg')
            ->join('pickups as p', 'wg.pickup_id', '=', 'p.pickup_id')
            ->join('schedules as s', 'p.schedule_id', '=', 's.schedule_id')
            ->join('sites as st', 's.site_id', '=', 'st.id')
            ->join('waste_types as wt', 'wg.waste_type_id', '=', 'wt.id')
            ->join('customers as c', 'p.customer_id', '=', 'c.customer_id')
            ->join('handling_dispositions as hd', 'wg.handling_disposition_id', '=', 'hd.id')
            ->select(
                'c.name as company_name',
                'wt.name as waste_type',
                'hd.name as treatment_option',
                'st.name as site_name',
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'kg' THEN wg.waste_received ELSE 0 END) as total_kg"),
                DB::raw("SUM(CASE WHEN wg.waste_received_unit = 'm3' THEN wg.waste_received ELSE 0 END) as total_m3")
            )
            ->whereMonth('p.created_at', $month)
            ->where('p.customer_id', $company)
            ->where('s.site_id', $site)
            ->groupBy('c.name', 'wt.name', 'hd.name', 'st.name')
            ->orderBy('c.name')
            ->get();

        $companyName = optional($data->first())->company_name;
        $monthName = DateTime::createFromFormat('!m', $month)->format('F');
        $company = Customer::where('customer_id', $company)->first();
        $site = Site::where('company_id', optional($company)->id)->value('name');

        return view('certificates.certificate', compact('data', 'companyName', 'monthName', 'site'));
    }

    public function getSite(Request $request)
    {
        $sites = collect();
        $company = Customer::where('customer_id', $request->company_id)->first();

        if (empty($company)) {
            return response()->json([
                'message' => $sites
            ]);
        }

        $sites = Site::orderBy('name', 'ASC')
            ->where('company_id', $company->id)
            ->get();

        return response()->json([
            'message' => $sites
        ]);
    }
}
