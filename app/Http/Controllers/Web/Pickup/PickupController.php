<?php

namespace App\Http\Controllers\Web\Pickup;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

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

    public function printManifest(Pickup $pickup)
    {
        try {
            // Create the mPDF document
            $mpdf = new Mpdf(
                [
                    'mode' => 'c',
                    'format' => 'A4',
                    'margin_left' => 10,
                    'margin_right' => 8,
                    'margin_top' => 2,
                    'margin_bottom' => 10,
                    'margin_header' => 3,
                    'margin_footer' => 2
                ]
            );

            $data = [
                'title' => 'Customer Manifest',
                'fileName' => isset($pickup->pickup_id) ? $pickup->pickup_id . '_' . time() : 'customer_manifest' . time()
            ];

            $logoPath = public_path('assets/images/zoil.jpg');
            if (file_exists($logoPath)) {
                $logoData = base64_encode(file_get_contents($logoPath));
                $logoSrc = 'data: ' . mime_content_type($logoPath) . ';base64,' . $logoData;
            } else {
                $logoSrc = null;
            }

            $repPath = public_path('storage/images/companyRep/' . $pickup->companyRep->signature ?? '');
            if (file_exists($repPath)) {
                $repData = base64_encode(file_get_contents($repPath));
                $repSrc = 'data: ' . mime_content_type($repPath) . ';base64,' . $repData;
            } else {
                $repSrc = null;
            }

            $transporterPath = public_path('storage/images/transporter/' . $pickup->wasteTransporter->signature ?? '');
            if (file_exists($transporterPath)) {
                $transporterData = base64_encode(file_get_contents($transporterPath));
                $transporterSrc = 'data: ' . mime_content_type($transporterPath) . ';base64,' . $transporterData;
            } else {
                $transporterSrc = null;
            }

            $receiverPath = public_path('storage/images/receiver/' . $pickup->wasteReceiver->signature ?? '');
            if (file_exists($receiverPath)) {
                $receiverData = base64_encode(file_get_contents($receiverPath));
                $receiverSrc = 'data: ' . mime_content_type($receiverPath) . ';base64,' . $receiverData;
            } else {
                $receiverSrc = null;
            }

            $disposalTreatmentPath = public_path('storage/images/disposalTreatment/' . $pickup->wasteDisposalTreatment->signature ?? '');
            if (file_exists($disposalTreatmentPath)) {
                $disposalTreatmentData = base64_encode(file_get_contents($disposalTreatmentPath));
                $disposalTreatmentSrc = 'data: ' . mime_content_type($disposalTreatmentPath) . ';base64,' . $disposalTreatmentData;
            } else {
                $disposalTreatmentSrc  = null;
            }

            $imageSrc = [
                'logoSrc' => isset($logoSrc) ? $logoSrc : '',
                'repSrc' => $repSrc,
                'transporterSrc' => $transporterSrc,
                'receiverSrc' => $receiverSrc,
                'disposalTreatmentSrc' => $disposalTreatmentSrc
            ];

            // Load the view content
            $html = view('pickups.manifest', ['pickup' => $pickup, 'imageSrc' => $imageSrc])->render();

            // Set document properties
            $mpdf->SetProtection(['print']);
            $mpdf->SetTitle($data['title']);
            $mpdf->SetAuthor("Zoil Services Limited");
            $mpdf->SetWatermarkText("Zoil Services Limited");
            $mpdf->showWatermarkText = true;
            $mpdf->watermark_font = 'DejaVuSansCondensed';
            $mpdf->watermarkTextAlpha = 0.1;
            $mpdf->WriteHTML($html);
            $pdf_path = $data['fileName'];
            $mpdf->Output($pdf_path . '.pdf', 'I');
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }
}
