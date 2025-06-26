<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use App\Models\WasteGenerator;
use Illuminate\Http\Request;

class PickupReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!auth()->user()->can('reports.view')) {
                abort(403, 'Unauthorized action.');
            }

            if (request()->ajax()) {

                if ($request->report_type == 1) {

                    $data = Pickup::query()
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->get();

                    $customWasteData = [];

                    foreach ($data as $pickup) {
                        $wasteData = $pickup->customWasteGenerator();
                        $wasteData2 = $pickup->customWasteGenerator2();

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
                            'received_by' => $pickup->wasteReceiver->first()?->receivedBy->name ?? 'N/A',
                            'receiving_location' => $pickup->wasteReceiver->first()?->locationType->name ?? 'N/A',
                            'treatment_location' => !isset($pickup->wasteDisposalTreatment->authorizedBy) ?
                                $pickup->wasteDisposalTreatment->location->name ?? '' : '---',
                            'disposal_location' => isset($pickup->wasteDisposalTreatment->authorizedBy) ?
                                $pickup->wasteDisposalTreatment->location->name ?? '' : '---',
                            'created_by' => $pickup->createdBy->name ?? '',
                            'created_at' => $pickup->created_at
                        ];

                        foreach ($wasteData as $data) {
                            if ($data->waste_received_unit == 'kg') {
                                $formattedData['waste_received_kg'] = $data->total_waste;
                            } elseif ($data->waste_received_unit == 'm3') {
                                $formattedData['waste_received_m3'] = $data->total_waste;
                            }
                        }

                        foreach ($wasteData2 as $data) {
                            $formattedData['waste_received_pcs'] = $data->total_waste_pcs;
                        }

                        $customWasteData[] = $formattedData;
                    }
                } else {
                    $customWasteData = Pickup::query()
                        ->selectRaw('wt.name as waste_type, SUM(CASE WHEN wg.waste_received_unit = "kg" THEN wg.waste_received ELSE 0 END) 
                        as waste_picked_kg,SUM(CASE WHEN wg.waste_received_unit = "m3" THEN wg.waste_received ELSE 0 END) as waste_picked_m3,
                        SUM(wg.waste_received_pcs) as waste_picked_pcs')
                        ->leftJoin('waste_generators as wg', 'pickups.pickup_id', 'wg.pickup_id')
                        ->leftJoin('waste_types as wt', 'wg.waste_type_id', 'wt.id')
                        ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                            $query->whereBetween('wg.created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                        })
                        ->when($request->filled('status'), function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->groupBy('wg.waste_type_id')
                        ->havingRaw('waste_type IS NOT NULL')
                        ->get();
                }


                return datatables()->of($customWasteData)
                    ->addIndexColumn()
                    ->editColumn('created_at', function ($row) {
                        return $row['created_at'];
                    })
                    ->make(true);
            }

            return view('reports.pickup-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function graph(Request $request)
    {
        try {
            $overallTotalWasteKg = WasteGenerator::query()
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->where('waste_received_unit', 'kg')
                ->sum('waste_received');

            $dataKg = WasteGenerator::query()
                ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
                COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteKg])
                ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('waste_generators.created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->where('waste_received_unit', 'kg')
                ->groupBy('waste_types.name')
                ->get();

            $overallTotalWasteM3 = WasteGenerator::query()
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->where('waste_received_unit', 'm3')
                ->sum('waste_received');

            $dataM3 = WasteGenerator::query()
                ->selectRaw('waste_types.name as waste_type,COALESCE(SUM(waste_received), 0) as total_waste,
                COALESCE(SUM(waste_received) / ? * 100, 0) as percentage', [$overallTotalWasteM3])
                ->leftJoin('waste_types', 'waste_generators.waste_type_id', '=', 'waste_types.id')
                ->when(($request->filled('from_date') && $request->filled('to_date')), function ($query) use ($request) {
                    $query->whereBetween('waste_generators.created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
                })
                ->where('waste_received_unit', 'm3')
                ->groupBy('waste_types.name')
                ->get();

            $labels = [];
            $graphData = [];

            $labels2 = [];
            $graphData2 = [];

            foreach ($dataKg as $item) {
                array_push($labels, $item->waste_type);
                array_push($graphData, $item->percentage);
            }

            foreach ($dataM3 as $item) {
                array_push($labels2, $item->waste_type);
                array_push($graphData2, $item->percentage);
            }

            return response()->json([
                'labels' => $labels,
                'labels2' => $labels2,
                'data' => $graphData,
                'data2' => $graphData2
            ]);
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
