<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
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
                        'received_by' => $pickup->wasteReceiver->receivedBy->name ?? 'N/A',
                        'receiving_location' => $pickup->wasteReceiver->locationType->name ?? 'N/A',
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
}
