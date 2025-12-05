<?php

namespace App\Http\Controllers\Web\Pickup;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use App\Models\WasteGenerator;
use App\Models\WasteTransporter;
use App\Models\WasteReceiver;
use App\Models\CompanyRep;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\HandlingDisposition;
use App\Models\HazardClass;
use App\Models\LocationType;
use App\Models\Site;
use App\Models\Transporter;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WasteDisposalTreatment;
use App\Models\WasteType;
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
                'received_by' => $pickup->wasteReceiver->first()?->receivedBy->name ?? 'N/A',
                'receiving_location' => $pickup->wasteReceiver->first()?->locationType->name ?? 'N/A',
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

    public function create() {}

    public function store() {}

    public function show(Pickup $pickup)
    {
        return view('pickups.show')->with([
            'pickup' => $pickup
        ]);
    }

    public function edit(Pickup $pickup)
    {
        $wasteTypes = WasteType::orderBy('name', 'ASC')->get();
        $hazardClasses = HazardClass::orderBy('name', 'ASC')->get();
        $handlingDispositions = HandlingDisposition::orderBy('name', 'ASC')->get();
        $dispositionLocations = LocationType::orderBy('name', 'ASC')->get();
        $companies = Customer::orderBy('name', 'ASC')->get();
        $sites = Site::orderBy('name', 'ASC')->get();
        $transporters = Transporter::orderBy('name', 'ASC')->get();
        $vehicles = Vehicle::orderBy('vehicle_number', 'ASC')->get();
        $drivers = Driver::orderBy('name', 'ASC')->get();
        $users = User::orderBy('name', 'ASC')->get();

        return view('pickups.edit', compact(
            'pickup',
            'wasteTypes',
            'hazardClasses',
            'handlingDispositions',
            'dispositionLocations',
            'companies',
            'sites',
            'transporters',
            'vehicles',
            'drivers',
            'users'
        ));
    }

    public function update(Request $request, Pickup $pickup)
    {
        // Validate the request data
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'site_name' => 'nullable|string|max:255',
            'company_rep_name' => 'nullable|string|max:255',
            'company_rep_phone' => 'nullable|string|max:255',
            'transporter_name' => 'nullable|string|max:255',
            'vehicle_number' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'transporter_phone' => 'nullable|string|max:255',
            'transporter_accuracy_declaration' => 'nullable|string',
            'receiving_location' => 'nullable|string|max:255',
            'receiver_name' => 'nullable|string|max:255',
            'receiver_phone' => 'nullable|string|max:255',
            'disposal_location' => 'nullable|string|max:255',
            'authorized_person' => 'nullable|string|max:255',
            'quantity_disposed' => 'nullable|string|max:255',
            'waste_types.*' => 'nullable|string|max:255',
            'container_numbers.*' => 'nullable|string|max:255',
            'epa_waste_codes.*' => 'nullable|string|max:255',
            'hazard_classes.*' => 'nullable|string|max:255',
            'waste_received.*' => 'nullable|string|max:255',
            'waste_received_unit.*' => 'nullable|string|max:255',
            'waste_received_pcs.*' => 'nullable|string|max:255',
            'op_container_numbers.*' => 'nullable|string|max:255',
            'op_waste_received.*' => 'nullable|string|max:255',
            'op_waste_received_unit.*' => 'nullable|string|max:255',
            'op_waste_received_pcs.*' => 'nullable|string|max:255',
            'handling_dispositions.*' => 'nullable|string|max:255',
            'locations.*' => 'nullable|string|max:255',
            'company_rep_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'transporter_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'receiver_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'disposal_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update customer information if exists
        if ($pickup->customer) {
            $pickup->update([
                'customer_id' => $request->customer_name,
            ]);
        }

        // Update site information if exists
        if ($pickup->schedule && $pickup->schedule->site) {
            $pickup->schedule->update([
                'site_id' => $request->site_name,
            ]);
        }

        // Update company rep information
        if ($pickup->companyRep) {
            $companyRepData = [
                'name' => $request->company_rep_name,
                'phone' => $request->company_rep_phone,
                'created_at' => $request->company_rep_date
            ];

            $pickup->companyRep->update($companyRepData);

            // Handle signature upload
            if ($request->hasFile('company_rep_signature')) {
                $image = $request->file('company_rep_signature');
                $image_name = CompanyRep::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/companyRep');
                $image->move($pictureDestinationPath, $image_name);
                $pickup->companyRep->update(['signature' => $image_name]);
            }
        }

        // Update waste transporter information
        if ($pickup->wasteTransporter) {
            // Update transporter if exists
            $wasteTransporterData = [
                'transporter_id' => $request->transporter_name,
                'vehicle_id' => $request->vehicle_number,
                'driver_id' => $request->driver_name,
                'accuracy_decleration' => $request->transporter_accuracy_declaration,
                'created_at' => $request->transporter_date
            ];

            $pickup->wasteTransporter->update($wasteTransporterData);

            // Handle signature upload
            if ($request->hasFile('transporter_signature')) {
                $image = $request->file('transporter_signature');
                $image_name = WasteTransporter::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/transporter');
                $image->move($pictureDestinationPath, $image_name);
                $pickup->wasteTransporter->update(['signature' => $image_name]);
            }
        }

        // Update waste receiver information
        if ($pickup->wasteReceiver && $pickup->wasteReceiver->count() > 0) {
            // Loop through each waste receiver
            foreach ($pickup->wasteReceiver as $wasteReceiver) {
                $wasteReceiverData = [
                    'location_type_id' => $request->receiving_location,
                    'received_by' => $request->receiver_name,
                    'accuracy_decleration' => $request->accuracy_declaration,
                    'created_at' => $request->receiver_date
                ];

                $wasteReceiver->update($wasteReceiverData);
            }

            // Handle signature upload - apply to all waste receivers for this pickup
            if ($request->hasFile('receiver_signature')) {
                $image = $request->file('receiver_signature');
                $image_name = WasteReceiver::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/receiver');
                $image->move($pictureDestinationPath, $image_name);

                // Update signature for all waste receivers of this pickup
                foreach ($pickup->wasteReceiver as $wasteReceiver) {
                    $wasteReceiver->update(['signature' => $image_name]);
                }
            }
        }
        $data = [];
        // Update waste disposal treatment information
        if ($pickup->wasteDisposalTreatment) {
            $wasteDisposalTreatmentData = [
                'location_type_id' => $request->disposal_location,
                'authorized_by' => $request->authorized_person,
                'quantity_disposed' => $request->quantity_disposed,
                'created_at' => $request->disposal_date
            ];

            $pickup->wasteDisposalTreatment->update($wasteDisposalTreatmentData);

            // Handle signature upload
            if ($request->hasFile('disposal_signature')) {
                $image = $request->file('disposal_signature');
                $image_name = WasteDisposalTreatment::generateImageFileName();
                $image_name = $image_name . '.' . $image->getClientOriginalExtension();
                $pictureDestinationPath = storage_path('app/public/images/disposalTreatment');
                $image->move($pictureDestinationPath, $image_name);
                $pickup->wasteDisposalTreatment->update(['signature' => $image_name]);
            }
        }

        // Update waste generator information
        if ($request->has('waste_generator_ids')) {
            foreach ($request->waste_generator_ids as $index => $id) {
                $wasteGenerator = WasteGenerator::find($id);

                if ($wasteGenerator) {
                    // Update container numbers
                    $wasteGeneratorData = [
                        'waste_type_id' => $request->waste_types[$index] ?? '',
                        'container_number' => $request->container_numbers[$index] ?? 'N/A',
                        'epa_waste_code' => $request->epa_waste_codes[$index] ?? '',
                        'hazard_class_id' => $request->hazard_classes[$index] ?? '',
                        'waste_received' => $request->waste_received[$index] ?? '',
                        'waste_received_unit' => $request->waste_received_unit[$index] ?? '',
                        'waste_received_pcs' => $request->waste_received_pcs[$index] ?? '',
                        'op_container_number' => $request->op_container_numbers[$index] ?? 'N/A',
                        'op_waste_received' => $request->op_waste_received[$index] ?? '',
                        'op_waste_received_unit' => $request->op_waste_received_unit[$index] ?? '',
                        'op_waste_received_pcs' => $request->op_waste_received_pcs[$index] ?? '',
                        'handling_disposition_id' => $request->handling_dispositions[$index] ?? '',
                        'disposition_location_id' => $request->disposition_locations[$index] ?? ''
                    ];

                    $wasteGenerator->update($wasteGeneratorData);
                }
            }
        }

        return redirect()->route('pickups.index')->with('success', 'Pickup updated successfully');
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

            $logoPath = public_path('assets/images/zeal-logo.jpeg');
            if (file_exists($logoPath)) {
                $logoData = base64_encode(file_get_contents($logoPath));
                $logoSrc = 'data: ' . mime_content_type($logoPath) . ';base64,' . $logoData;
            } else {
                $logoSrc = null;
            }

            if (isset($pickup->companyRep) && $pickup->companyRep->signature) {
                $repPath = public_path('storage/images/companyRep/' . $pickup->companyRep->signature);
                if (file_exists($repPath)) {
                    $repData = base64_encode(file_get_contents($repPath));
                    $repSrc = 'data: ' . mime_content_type($repPath) . ';base64,' . $repData;
                } else {
                    $repSrc = null;
                }
            } else {
                $repSrc = null;
            }

            if (isset($pickup->wasteTransporter) && $pickup->wasteTransporter->signature) {
                $transporterPath = public_path('storage/images/transporter/' . $pickup->wasteTransporter->signature);
                if (file_exists($transporterPath)) {
                    $transporterData = base64_encode(file_get_contents($transporterPath));
                    $transporterSrc = 'data: ' . mime_content_type($transporterPath) . ';base64,' . $transporterData;
                } else {
                    $transporterSrc = null;
                }
            } else {
                $transporterSrc = null;
            }


            if (isset($pickup->wasteReceiver) &&  $pickup->wasteReceiver->first()?->signature) {
                $receiverPath = public_path('storage/images/receiver/' . $pickup->wasteReceiver->first()?->signature);
                if (file_exists($receiverPath)) {
                    $receiverData = base64_encode(file_get_contents($receiverPath));
                    $receiverSrc = 'data: ' . mime_content_type($receiverPath) . ';base64,' . $receiverData;
                } else {
                    $receiverSrc = null;
                }
            } else {
                $receiverSrc = null;
            }


            if (isset($pickup->wasteDisposalTreatment) && $pickup->wasteDisposalTreatment->signature) {
                $disposalTreatmentPath = public_path('storage/images/disposalTreatment/' . $pickup->wasteDisposalTreatment->signature);
                if (file_exists($disposalTreatmentPath)) {
                    $disposalTreatmentData = base64_encode(file_get_contents($disposalTreatmentPath));
                    $disposalTreatmentSrc = 'data: ' . mime_content_type($disposalTreatmentPath) . ';base64,' . $disposalTreatmentData;
                } else {
                    $disposalTreatmentSrc  = null;
                }
            } else {
                $disposalTreatmentSrc  = null;
            }

            $imageSrc = [
                'logoSrc' => $logoSrc,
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
            $mpdf->SetAuthor("Zeal Environmental Technologies");
            $mpdf->SetWatermarkText("Zeal Environmental Technologies");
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
