<?php

namespace App\Http\Controllers\Web\Pickup;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('pickups.view')) {
            abort(403, 'Unauthorized action.');
        }

        $pickups = Pickup::orderBy('created_at', 'DESC')->get();

        $customWasteData = [];

        foreach ($pickups as $pickup) {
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
                'recorded_by' => $pickup->createdBy->name ?? '',
                'recorded_date' => $pickup->created_at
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

        return view('pickups.index')->with([
            'pickups' => $pickups,
            'customWasteData' => $customWasteData
        ]);
    }

    public function create()
    {
    }

    public function store()
    {
    }

    public function show(Pickup $pickup)
    {
        return view('pickups.show')->with([
            'pickup' => $pickup
        ]);
    }

    public function edit()
    {
    }

    public function update()
    {
    }
}
