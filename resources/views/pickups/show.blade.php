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
    </style>
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-6 col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Pickup</h4>
                    </div>

                    <div>
                        <a href="{{ route('pickups.index') }}" class="btn btn-primary btn-sm ms-2">Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        <form method="POST" action="{{ route('pickups.store') }}">
                            @csrf

                            <div class="row">
                                <div class="mb-4 col-md-12">

                                    <table id="table">
                                        <tr>
                                            <td colspan="12">
                                                <label class="form-label"><strong>PART A: WASTE GENERATOR</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><b>Name of Company</b></td>
                                            <td colspan="4">{{ $pickup->customer->name ?? '' }}</td>
                                            <td colspan="2"><b>Site Location</b></td>
                                            <td colspan="4">{{ $pickup->schedule->site->name ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td colspan="5"><span style="color:red;font-weight:bold">Receiver use only
                                                    (PART C)</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Waste Description</th>
                                            <th>Container Number</th>
                                            <th>Ghana EPA Waste Code</th>
                                            <th>Hazard Class (H/NH)</th>
                                            <th>Quantity Received</th>
                                            <th>Units (kh/m3)</th>
                                            <th>PCS</th>
                                            <th>Container Number</th>
                                            <th>Quantity Received</th>
                                            <th>Units (kh/m3)</th>
                                            <th>PCS</th>
                                            <th>Handling Disposition</th>
                                        </tr>
                                        <tr>
                                            <td>{{ $pickup->wasteGenerator->wasteType->name ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->container_number ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->wasteType->epa_waste_code ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->hazardClass->name ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->waste_received ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->waste_received_unit ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->waste_received_pcs ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->op_container_number ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->op_waste_received ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->op_waste_received_unit ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->op_waste_received_pcs ?? '' }}</td>
                                            <td>{{ $pickup->wasteGenerator->handlingDisposition->name ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">I declare that the information provided in <span
                                                    style="font-weight:bold">(PART A)</span> is correct and complete</td>
                                        </tr>
                                        <tr>
                                            <td colspan="6"><b>Name of Company Rep.:</b>
                                                {{ $pickup->companyRep->rep->name ?? '' }}</td>

                                            @if (isset($pickup->companyRep->signature))
                                                <td colspan="6"><b>Signature:</b> <img
                                                        src="{{ asset('storage/images/companyRep/' . $pickup->companyRep->signature) }}"
                                                        height="50" width="150">
                                                </td>
                                            @else
                                                <td colspan="6"><b>Signature:</b> N/A</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td colspan="6"><b>Telephone:</b>
                                                {{ $pickup->companyRep->rep->phone ?? '' }}
                                            </td>
                                            <td colspan="6"><b>Date:</b> {{ $pickup->companyRep->created_at ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="12" style="height:40px"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                                <label class="form-label"><strong>PART B: WASTE TRANSPORTER</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            @if (isset($pickup->wasteTransporter->transporter))
                                                <td colspan="6"><b>Name of
                                                        Transporter:</b>
                                                    {{ $pickup->wasteTransporter->transporter->name ?? '' }}
                                                </td>
                                            @else
                                                <td colspan="6"><b>Name of Transporter:</b> N/A</td>
                                            @endif

                                            @if (isset($pickup->wasteTransporter->vehicle))
                                                <td colspan="12"><b>Vehicle No.:</b>
                                                    {{ $pickup->wasteTransporter->vehicle->vehicle_number ?? '' }}</td>
                                            @else
                                                <td colspan="12"><b>Vehicle No.:</b> N/A</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            @if (isset($pickup->wasteTransporter->driver))
                                                <td colspan="6"><b>Driver Name:</b>
                                                    {{ $pickup->wasteTransporter->driver->name ?? '' }}</td>
                                            @else
                                                <td colspan="6"><b>Driver Name:</b> N/A</td>
                                            @endif

                                            @if (isset($pickup->wasteTransporter->signature))
                                                <td colspan="6"><b>Signature:</b> <img
                                                        src="{{ asset('storage/images/transporter/' . $pickup->wasteTransporter->signature) }}"
                                                        height="50" width="150">
                                                </td>
                                            @else
                                                <td colspan="6"><b>Signature:</b> N/A</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            @if (isset($pickup->wasteTransporter->driver))
                                                <td colspan="6"><b>Telephone:</b>
                                                    {{ $pickup->wasteTransporter->driver->phone ?? '' }}</td>
                                            @elseif (isset($pickup->wasteTransporter->transporter))
                                                <td colspan="6"><b>Telephone:</b>
                                                    {{ $pickup->wasteTransporter->transporter->phone ?? '' }}</td>
                                            @else
                                                <td colspan="6"><b>Telephone:</b> N/A</td>
                                            @endif
                                            <td colspan="6"><b>Date:</b>
                                                {{ $pickup->wasteTransporter->created_at ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                                I declare that I have received the specified waste and quantities described
                                                in <span style="font-weight:bold">PART A</span> for delivery to the intended
                                                receiver and have verified that the information in <span
                                                    style="font-weight:bold">PART A</span> is accurate and
                                                complete.
                                                <b>{{ $pickup->wasteTransporter->accuracy_decleration ?? '' }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="12" style="height:40px"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                                <label class="form-label"><strong>PART C: WASTE RECEIVER</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                                <b>Receiving location (Site Name and Address):</b>
                                                {{ $pickup->wasteReceiver->locationType->name ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6"><b>Name:</b>
                                                {{ $pickup->wasteReceiver->receivedBy->name ?? '' }}
                                            </td>

                                            @if (isset($pickup->wasteReceiver->signature))
                                                <td colspan="6"><b>Signature:</b> <img
                                                        src="{{ asset('storage/images/receiver/' . $pickup->wasteReceiver->signature) }}"
                                                        height="50" width="150">
                                                </td>
                                            @else
                                                <td colspan="6"><b>Signature:</b> N/A</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td colspan="6"><b>Telephone:</b>
                                                {{ $pickup->wasteReceiver->receivedBy->phone ?? '' }}</td>
                                            <td colspan="6"><b>Date:</b> {{ $pickup->wasteReceiver->created_at ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                                I declare that I have received the specified waste and quantities described
                                                in <span style="font-weight:bold">PART A</span> for delivery to the intended
                                                receiver and have verified that the information in <span
                                                    style="font-weight:bold">PART A</span> is accurate and
                                                complete. <b>{{ $pickup->wasteReceiver->accuracy_decleration ?? '' }}</b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="12" style="height:40px"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                                <label class="form-label"><strong>PART D: WASTE DISPOSAL/TREATMENT
                                                        LOCATION</strong></label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="12"><b>Location:
                                                </b>{{ $pickup->wasteDisposalTreatment->location->name ?? '' }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="6"><b>Date:
                                                </b>{{ $pickup->wasteDisposalTreatment->created_at ?? '' }}
                                            </td>

                                            @if (isset($pickup->wasteDisposalTreatment->signature))
                                                <td colspan="6"><b>Signature:</b> <img
                                                        src="{{ asset('storage/images/disposalTreatment/' . $pickup->wasteDisposalTreatment->signature) }}"
                                                        height="50" width="150">
                                                </td>
                                            @else
                                                <td colspan="6"><b>Signature:</b> N/A</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                                <span style="color:red">THIS SECTION IS ONLY TO BE COMPLETED IF WASTE IS
                                                    DSIPOSED OFF AT THE
                                                    LANDFILL</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6"><b>Name of authorized
                                                    person:</b>
                                                {{ $pickup->wasteDisposalTreatment->authorizedBy->name ?? 'N/A' }}
                                            </td>
                                            <td colspan="6"><b>Quantity Disposed:</b>
                                                {{ $pickup->wasteDisposalTreatment->quantity_disposed ?? '' }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>


                                <div class="mb-4 col-md-12">
                                    <button type="submit" class="btn btn-primary"
                                        style="width:200px;margin-top:50px;">Print</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
@endsection
