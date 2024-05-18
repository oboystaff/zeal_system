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


                return datatables()->of($data)
                    ->addIndexColumn()
                    ->editColumn('name', function (Pickup $pickup) {
                        return $pickup->customer->name ?? '';
                    })
                    ->editColumn('site', function (Pickup $pickup) {
                        return $pickup->schedule->site->name ?? '';
                    })
                    ->editColumn('waste_picked_kg', function (Pickup $pickup) {
                        if (isset($pickup->wasteGenerator->waste_received_unit)) {
                            if ($pickup->wasteGenerator->waste_received_unit == 'kg') {
                                return $pickup->wasteGenerator->waste_received ?? '';
                            } else {
                                return '---';
                            }
                        } else {
                            return 'N/A';
                        }
                    })
                    ->editColumn('waste_picked_m3', function (Pickup $pickup) {
                        if (isset($pickup->wasteGenerator->waste_received_unit)) {
                            if ($pickup->wasteGenerator->waste_received_unit == 'm3') {
                                return $pickup->wasteGenerator->waste_received ?? '';
                            } else {
                                return '---';
                            }
                        } else {
                            return 'N/A';
                        }
                    })
                    ->editColumn('waste_picked_pcs', function (Pickup $pickup) {
                        return $pickup->wasteGenerator->waste_received_pcs ?? '---';
                    })
                    ->editColumn('transporter', function (Pickup $pickup) {
                        return $pickup->wasteTransporter->transporter->name ?? '---';
                    })
                    ->editColumn('driver', function (Pickup $pickup) {
                        return $pickup->wasteTransporter->driver->name ?? '---';
                    })
                    ->editColumn('vehicle', function (Pickup $pickup) {
                        return $pickup->wasteTransporter->vehicle->vehicle_number ?? '---';
                    })
                    ->editColumn('received_by', function (Pickup $pickup) {
                        return $pickup->wasteReceiver->receivedBy->name ?? 'N/A';
                    })
                    ->editColumn('receiving_location', function (Pickup $pickup) {
                        return $pickup->wasteReceiver->locationType->name ?? 'N/A';
                    })
                    ->editColumn('treatment_location', function (Pickup $pickup) {
                        if (!isset($pickup->wasteDisposalTreatment->authorizedBy)) {
                            return $pickup->wasteDisposalTreatment->location->name ?? '';
                        } else {
                            return '---';
                        }
                    })
                    ->editColumn('disposal_location', function (Pickup $pickup) {
                        if (isset($pickup->wasteDisposalTreatment->authorizedBy)) {
                            return $pickup->wasteDisposalTreatment->location->name ?? '';
                        } else {
                            return '---';
                        }
                    })
                    ->editColumn('created_by', function (Pickup $pickup) {
                        return $pickup->createdBy->name ?? '';
                    })
                    ->editColumn('created_at', function (Pickup $pickup) {
                        return $pickup->created_at;
                    })
                    ->make(true);
            }

            return view('reports.pickup-report');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
