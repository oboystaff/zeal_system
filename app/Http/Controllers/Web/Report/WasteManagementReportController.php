<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\HandlingDisposition;
use Illuminate\Http\Request;
use App\Models\Pickup;
use Psr\Log\NullLogger;

class WasteManagementReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            $handlingDispostions = HandlingDisposition::get();


            if (request()->ajax()) {

                if ($request->report_type == 1) {

                    $data = Pickup::query()
                        ->with(['wasteGenerator' => function ($query) use ($request) {
                            $query->select(
                                'pickup_id',
                                'waste_received_unit',
                                'handling_dispositions.name as disposition',
                                \DB::raw('SUM(waste_received) as total_waste'),
                                \DB::raw('SUM(waste_received_pcs) as total_waste_pcs')
                            )
                                ->leftJoin('handling_dispositions', 'waste_generators.handling_disposition_id', 'handling_dispositions.id')
                                ->when($request->filled('handling_disposition'), function ($query) use ($request) {
                                    $query->where('handling_disposition_id', $request->handling_disposition);
                                })
                                ->groupBy('pickup_id', 'waste_received_unit');
                        }])
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('handling_disposition'), function ($query) use ($request) {
                            $query->whereHas('wasteGenerator', function ($qry) use ($request) {
                                $qry->where('handling_disposition_id', $request->handling_disposition);
                            });
                        })
                        ->get();

                    $customWasteData = [];

                    foreach ($data as $pickup) {

                        $formattedData = [
                            'id' => $pickup->id,
                            'pickup_id' => $pickup->pickup_id,
                            'customer_id' => $pickup->customer_id,
                            'name' => $pickup->customer->name ?? '',
                            'site' => $pickup->schedule->site->name ?? '',
                            'waste_received_kg' => 0,
                            'waste_received_m3' => 0,
                            'waste_received_pcs' => 0,
                            'transporter' => $pickup->wasteTransporter->transporter->name ?? '---',
                            'driver' => $pickup->wasteTransporter->driver->name ?? '---',
                            'vehicle' => $pickup->wasteTransporter->vehicle->vehicle_number ?? '---',
                            'received_by' => $pickup->wasteReceiver->receivedBy->name ?? 'N/A',
                            'receiving_location' => $pickup->wasteReceiver->locationType->name ?? 'N/A',
                            'treatment_location' => !isset($pickup->wasteDisposalTreatment->authorizedBy) ?
                                $pickup->wasteDisposalTreatment->location->name ?? '' : '---',
                            'disposal_location' => isset($pickup->wasteDisposalTreatment->authorizedBy) ?
                                $pickup->wasteDisposalTreatment->location->name ?? '' : '---',
                            'handling_disposition' => '---',
                            'created_by' => $pickup->createdBy->name ?? '',
                            'created_at' => $pickup->created_at
                        ];

                        foreach ($pickup->wasteGenerator as $data) {
                            if ($data->waste_received_unit == 'kg') {
                                $formattedData['waste_received_kg'] = $data->total_waste;
                                $formattedData['waste_received_pcs'] += $data->total_waste_pcs;
                            } elseif ($data->waste_received_unit == 'm3') {
                                $formattedData['waste_received_m3'] = $data->total_waste;
                                $formattedData['waste_received_pcs'] += $data->total_waste_pcs;
                            }

                            $formattedData['handling_disposition'] = $data->disposition;
                        }

                        $customWasteData[] = $formattedData;
                    }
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
                    ->editColumn('created_at', function ($row) {
                        return $row['created_at'];
                    })
                    ->make(true);
            }

            return view('reports.waste-management-report')->with([
                'handlingDispositions' => $handlingDispostions
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function graph(Request $request)
    {
        try {
            $data = Pickup::query()
                ->selectRaw('hd.name as handling_disposition, SUM(CASE WHEN wg.waste_received_unit = "kg" THEN wg.waste_received ELSE 0 END) 
                as waste_picked_kg,SUM(CASE WHEN wg.waste_received_unit = "m3" THEN wg.waste_received ELSE 0 END) as waste_picked_m3,
                SUM(wg.waste_received_pcs) as waste_picked_pcs')
                ->leftJoin('waste_generators as wg', 'pickups.pickup_id', 'wg.pickup_id')
                ->leftJoin('handling_dispositions as hd', 'wg.handling_disposition_id', 'hd.id')
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('wg.created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->when(($request->handling_disposition !== '' && $request->handling_disposition !== null), function ($query) use ($request) {
                    $query->whereHas('wasteGenerator', function ($qry) use ($request) {
                        $qry->where('handling_disposition_id', $request->handling_disposition);
                    });
                })
                ->groupBy('wg.handling_disposition_id')
                ->havingRaw('handling_disposition IS NOT NULL')
                ->get();

            $labels = [];
            $graphData = [];

            foreach ($data as $item) {
                array_push($labels, $item->handling_disposition);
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
