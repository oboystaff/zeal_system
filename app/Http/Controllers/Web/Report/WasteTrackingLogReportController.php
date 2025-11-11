<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HandlingDisposition;
use App\Models\Pickup;
use App\Models\WasteGenerator;


class WasteTrackingLogReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {

                if ($request->report_type == 1) {

                    $wasteGenerators = WasteGenerator::with(['wasteType', 'wasteTransporter', 'wasteReceivers'])
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('handling_disposition'), function ($query) use ($request) {
                            $query->whereHas('wasteGenerator', function ($qry) use ($request) {
                                $qry->where('handling_disposition_id', $request->handling_disposition);
                            });
                        })
                        ->get();

                    $customWasteData = $wasteGenerators->map(function ($generator) {
                        $firstReceiver = $generator->wasteReceivers->first();

                        return [
                            'id' => $generator->id,
                            'pickup_id' => $generator->pickup_id,
                            'date_received' => $generator->created_at,
                            'waste_description' => $generator->wasteType->name ?? null,
                            'driver' => $generator->wasteTransporter->driver->name ?? null,
                            'vehicle_number' => $generator->wasteTransporter->vehicle_id ?? null,
                            'company_name' => $generator->pickup->customer->name ?? null,
                            'collection_address' => $generator->pickup->schedule->site->name ?? null,
                            'waste_wtn_number' => $generator->container_number,
                            'gwc_code' => $generator->epa_waste_code,
                            'quantity_kg' => $generator->waste_received_unit === 'kg' ? $generator->waste_received : 'N/A',
                            'quantity_ltrs' => $generator->waste_received_unit === 'm3' ? $generator->waste_received : 'N/A',
                            'quantity_pcs' => $generator->waste_received_pcs,
                            'waste_management_option' => $generator->handlingDisposition->name ?? null,
                            'staorage_area_of_waste' => '',
                            'date_disposed' => $generator->pickup->wasteDisposalTreatment->created_at ?? null,
                            'quantity_disposed' => $generator->pickup->wasteDisposalTreatment->quantity_disposed ?? null,
                            'quantity_left' => 'None',
                            'final_disposal_site' => $generator->pickup->wasteDisposalTreatment->location->name ?? null,
                            'final_disposal_date' => $generator->pickup->wasteDisposalTreatment->created_at ?? null,
                            'final_disposal_truck' => $generator->wasteTransporter->vehicle_id ?? null,
                            'certificate_required' => 'No',
                            'remarks' => $generator->handlingDisposition->name ?? null,
                            'receiver' => $firstReceiver?->receivedBy?->name ?? null,
                        ];
                    });
                } else {
                    $customWasteData = Pickup::query()
                        ->selectRaw('hd.name as handling_disposition, SUM(CASE WHEN wg.waste_received_unit = "kg" THEN wg.waste_received ELSE 0 END) 
                        as waste_picked_kg,SUM(CASE WHEN wg.waste_received_unit = "m3" THEN wg.waste_received ELSE 0 END) as waste_picked_m3,
                        SUM(wg.waste_received_pcs) as waste_picked_pcs')
                        ->leftJoin('waste_generators as wg', 'pickups.pickup_id', 'wg.pickup_id')
                        ->leftJoin('handling_dispositions as hd', 'wg.handling_disposition_id', 'hd.id')
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('wg.created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('handling_disposition'), function ($query) use ($request) {
                            $query->whereHas('wasteGenerator', function ($qry) use ($request) {
                                $qry->where('handling_disposition_id', $request->handling_disposition);
                            });
                        })
                        ->groupBy('wg.handling_disposition_id')
                        ->havingRaw('handling_disposition IS NOT NULL')
                        ->get();
                }

                return datatables()->of($customWasteData)
                    ->addIndexColumn()
                    ->editColumn('driver', function ($row) {
                        return $row['driver'] ?? 'N/A';
                    })
                    ->editColumn('vehicle_number', function ($row) {
                        return $row['vehicle_number'] ?? 'N/A';
                    })
                    ->editColumn('collection_address', function ($row) {
                        return $row['collection_address'] ?? 'N/A';
                    })
                    ->editColumn('waste_wtn_number', function ($row) {
                        return $row['waste_wtn_number'] ?? 'N/A';
                    })
                    ->editColumn('waste_management_option', function ($row) {
                        return $row['waste_management_option'] ?? 'N/A';
                    })
                    ->editColumn('storage_area_of_waste', function ($row) {
                        return 'N/A';
                    })
                    ->editColumn('quantity_disposed', function ($row) {
                        return $row['quantity_disposed'] ?? 'N/A';
                    })
                    ->editColumn('final_disposal_site', function ($row) {
                        return $row['final_disposal_site'] ?? 'N/A';
                    })
                    ->editColumn('final_disposal_truck', function ($row) {
                        return $row['final_disposal_truck'] ?? 'N/A';
                    })
                    ->editColumn('date_received', function ($row) {
                        return \Carbon\Carbon::parse($row['date_received'])->format('d M, y');
                    })
                    ->editColumn('date_disposed', function ($row) {
                        return \Carbon\Carbon::parse($row['date_disposed'])->format('d M, y');
                    })
                    ->editColumn('final_disposal_date', function ($row) {
                        return \Carbon\Carbon::parse($row['final_disposal_date'])->format('d M, y');
                    })
                    ->make(true);
            }

            return view('reports.waste-tracking-log-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
