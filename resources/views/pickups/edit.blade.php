@extends('layouts.base')

@section('page-styles')
    <style>
        #table {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #table td,
        #table th {
            border: 1px solid #a3a0a0;
            padding: 8px;
            font-size: 14px;
        }

        #table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #table tr:hover {
            background-color: #ddd;
        }

        #table th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            color: rgb(13, 13, 13);
        }

        label,
        b {
            color: black;
        }

        .parent,
        .logo {
            display: flex;
            justify-content: center;
        }

        .parent label.title {
            font-size: 30px;
            margin-bottom: 30px;
            margin-top: -50px;
        }

        .ref {
            margin-bottom: 10px;
        }
    </style>
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">Edit Pickup</h4>
                    </div>

                    <div>
                        <a href="{{ route('pickups.index') }}" class="btn btn-primary btn-sm ms-2">Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        <form method="POST" action="{{ route('pickups.update', $pickup) }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="mb-4 col-md-12" id="print_manifest">
                                    <div class="logo">
                                        <img src="{{ asset('assets/images/zoil.jpg') }}" height="200" />
                                    </div>
                                    <div class="parent">
                                        <label class="title">WASTE TRANSFER NOTE</label>
                                    </div>
                                    <div class="ref">
                                        <label>REF NO:
                                            ZSL/PQC/FM/WTN/{{ substr(date('Y'), -2) }}/{{ $pickup->pickup_id }}</label>
                                    </div>
                                    <table id="table" class="table table-bordered">
                                        <tr>
                                            <td colspan="13">
                                                <label class="form-label"><strong>PART A: WASTE GENERATOR</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Name of Company:</b>
                                                <input type="text" name="customer_name" class="form-control"
                                                    value="{{ $pickup->customer->name ?? '' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Site Location:</b>
                                                <input type="text" name="site_name" class="form-control"
                                                    value="{{ $pickup->schedule->site->name ?? '' }}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td colspan="6"><span style="color:red;font-weight:bold">Receiver use only
                                                    (PART
                                                    C)</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Waste Description</th>
                                            <th>Container Number</th>
                                            <th>Ghana EPA Waste Code</th>
                                            <th>Hazard Class (H/NH)</th>
                                            <th>Quantity Received</th>
                                            <th>Units (kg/m3)</th>
                                            <th>PCS</th>
                                            <th>Container Number</th>
                                            <th>Quantity Received</th>
                                            <th>Units (kg/m3)</th>
                                            <th>PCS</th>
                                            <th>Handling Disposition</th>
                                            <th>Location</th>
                                        </tr>
                                        @foreach ($pickup->wasteGenerator as $index => $pw)
                                            <tr>
                                                <td>
                                                    <input type="text" name="waste_types[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->wasteType->name ?? '' }}">
                                                    <input type="hidden" name="waste_generator_ids[{{ $index }}]"
                                                        value="{{ $pw->id }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="container_numbers[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->container_number ?? 'N/A' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="epa_waste_codes[{{ $index }}]"
                                                        class="form-control"
                                                        value="{{ $pw->wasteType->epa_waste_code ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="hazard_classes[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->hazardClass->name ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="waste_received[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->waste_received ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="waste_received_unit[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->waste_received_unit ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="waste_received_pcs[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->waste_received_pcs ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="op_container_numbers[{{ $index }}]"
                                                        class="form-control"
                                                        value="{{ $pw->op_container_number ?? 'N/A' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="op_waste_received[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->op_waste_received ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text"
                                                        name="op_waste_received_unit[{{ $index }}]"
                                                        class="form-control"
                                                        value="{{ $pw->op_waste_received_unit ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="op_waste_received_pcs[{{ $index }}]"
                                                        class="form-control"
                                                        value="{{ $pw->op_waste_received_pcs ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="handling_dispositions[{{ $index }}]"
                                                        class="form-control"
                                                        value="{{ $pw->handlingDisposition->name ?? '' }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="locations[{{ $index }}]"
                                                        class="form-control" value="{{ $pw->location->name ?? '' }}">
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="13">I declare that the information provided in <span
                                                    style="font-weight:bold">(PART A)</span> is correct and complete</td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Name of Company Rep.:</b>
                                                <input type="text" name="company_rep_name" class="form-control"
                                                    value="{{ $pickup->companyRep->name ?? '' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Signature:</b>
                                                @if (isset($pickup->companyRep->signature))
                                                    <img src="{{ asset('storage/images/companyRep/' . $pickup->companyRep->signature) }}"
                                                        height="50" width="150">
                                                @else
                                                    N/A
                                                @endif
                                                <input type="file" name="company_rep_signature"
                                                    class="form-control mt-2">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Telephone:</b>
                                                <input type="text" name="company_rep_phone" class="form-control"
                                                    value="{{ $pickup->companyRep->phone ?? '' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Date:</b>
                                                <input type="date" name="company_rep_date" class="form-control"
                                                    value="{{ optional($pickup->companyRep)->created_at?->format('Y-m-d') }}">
                                            </td>
                                        </tr>

                                        <!-- PART B: WASTE TRANSPORTER -->
                                        <tr>
                                            <td colspan="13" style="height:40px"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">
                                                <label class="form-label"><strong>PART B: WASTE
                                                        TRANSPORTER</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Name of Transporter:</b>
                                                <input type="text" name="transporter_name" class="form-control"
                                                    value="{{ $pickup->wasteTransporter->transporter->name ?? 'Zoil Services Limited' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Vehicle No.:</b>
                                                <input type="text" name="vehicle_number" class="form-control"
                                                    value="{{ $pickup->wasteTransporter->vehicle->vehicle_number ?? 'N/A' }}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Driver Name:</b>
                                                <input type="text" name="driver_name" class="form-control"
                                                    value="{{ $pickup->wasteTransporter->driver->name ?? 'N/A' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Signature:</b>
                                                @if (isset($pickup->wasteTransporter->signature))
                                                    <img src="{{ asset('storage/images/transporter/' . $pickup->wasteTransporter->signature) }}"
                                                        height="50" width="150">
                                                @else
                                                    N/A
                                                @endif
                                                <input type="file" name="transporter_signature"
                                                    class="form-control mt-2">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Telephone:</b>
                                                <input type="text" name="transporter_phone" class="form-control"
                                                    value="{{ $pickup->wasteTransporter->driver->phone ?? ($pickup->wasteTransporter->transporter->phone ?? 'N/A') }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Date:</b>
                                                <input type="date" name="transporter_date" class="form-control"
                                                    value="{{ optional($pickup->wasteTransporter)->created_at?->format('Y-m-d') }}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">
                                                I declare that I have received the specified waste and quantities described
                                                in <span style="font-weight:bold">PART A</span> for delivery to the
                                                intended
                                                receiver and have verified that the information in <span
                                                    style="font-weight:bold">PART A</span> is accurate and
                                                complete.
                                                <input type="text" name="transporter_accuracy_declaration"
                                                    class="form-control"
                                                    value="{{ $pickup->wasteTransporter->accuracy_decleration ?? '' }}">
                                            </td>
                                        </tr>

                                        <!-- PART C: WASTE RECEIVER -->
                                        <tr>
                                            <td colspan="13" style="height:40px"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">
                                                <label class="form-label"><strong>PART C: WASTE RECEIVER</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">
                                                <b>Receiving location (Site Name and Address):</b>
                                                <input type="text" name="receiving_location" class="form-control"
                                                    value="{{ $pickup->wasteReceiver->first()?->locationType->name ?? '' }}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Name:</b>
                                                <input type="text" name="receiver_name" class="form-control"
                                                    value="{{ $pickup->wasteReceiver->first()?->receivedBy->name ?? '' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Signature:</b>
                                                @if (isset($pickup->wasteReceiver->first()?->signature))
                                                    <img src="{{ asset('storage/images/receiver/' . $pickup->wasteReceiver->first()?->signature) }}"
                                                        height="50" width="150">
                                                @else
                                                    N/A
                                                @endif
                                                <input type="file" name="receiver_signature"
                                                    class="form-control mt-2">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Telephone:</b>
                                                <input type="text" name="receiver_phone" class="form-control"
                                                    value="{{ $pickup->wasteReceiver->first()?->receivedBy->phone ?? '' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Date:</b>
                                                <input type="date" name="receiver_date" class="form-control"
                                                    value="{{ optional($pickup->wasteReceiver->first())->created_at?->format('Y-m-d') }}">
                                            </td>
                                        </tr>

                                        <!-- PART D: WASTE DISPOSAL/TREATMENT LOCATION -->
                                        <tr>
                                            <td colspan="13" style="height:40px"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">
                                                <label class="form-label"><strong>PART D: WASTE DISPOSAL/TREATMENT
                                                        LOCATION</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">
                                                <b>Location:</b>
                                                <input type="text" name="disposal_location" class="form-control"
                                                    value="{{ $pickup->wasteDisposalTreatment->location->name ?? '' }}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Date:</b>
                                                <input type="date" name="disposal_date" class="form-control"
                                                    value="{{ optional($pickup->wasteDisposalTreatment)->created_at?->format('Y-m-d') }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Signature:</b>
                                                @if (isset($pickup->wasteDisposalTreatment->signature))
                                                    <img src="{{ asset('storage/images/disposalTreatment/' . $pickup->wasteDisposalTreatment->signature) }}"
                                                        height="50" width="150">
                                                @else
                                                    N/A
                                                @endif
                                                <input type="file" name="disposal_signature"
                                                    class="form-control mt-2">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="13">
                                                <span style="color:red">THIS SECTION IS ONLY TO BE COMPLETED IF WASTE IS
                                                    DISPOSED OFF AT THE LANDFILL</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6">
                                                <b>Name of authorized person:</b>
                                                <input type="text" name="authorized_person" class="form-control"
                                                    value="{{ $pickup->wasteDisposalTreatment->authorizedBy->name ?? 'N/A' }}">
                                            </td>
                                            <td colspan="7">
                                                <b>Quantity Disposed:</b>
                                                <input type="text" name="quantity_disposed" class="form-control"
                                                    value="{{ $pickup->wasteDisposalTreatment->quantity_disposed ?? '' }}">
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="mb-4 col-md-12">
                                    <button type="submit" class="btn btn-success" style="width:200px;">Update</button>

                                    @php
                                        $companyRepSignature = $pickup->companyRep->signature ?? null;
                                        $wasteTransporterSignature = $pickup->wasteTransporter->signature ?? null;
                                        $wasteReceiverSignature = $pickup->wasteReceiver->first()?->signature ?? null;
                                        $wasteDisposalTreatmentSignature =
                                            $pickup->wasteDisposalTreatment->signature ?? null;
                                    @endphp
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
@endsection
