<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Zoil Waste Management System">
    <meta property="og:title" content="Zoil Waste Management System">
    <meta property="og:description" content="Zoil Waste Management System">
    <meta name="format-detection" content="telephone=no">

    <!-- PAGE TITLE HERE -->
    <title>Zoil Waste Management System</title>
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
            color: red;
        }

        .logo {
            margin-top: -30px;
        }

        div .parent {
            margin-top: -50px;
            font-size: 30px;
            margin-bottom: 30px;
        }

        .ref {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="card-body">
        <div class="basic-form">
            <div class="row">
                <div class="mb-4 col-md-12" id="print_manifest">
                    <div class="logo" align="center" style="margin-bottom:20px">
                        @if ($imageSrc['logoSrc'] !== null)
                            <img src="{{ $imageSrc['logoSrc'] }}" style="width:250px" />
                        @else
                            Image not found
                        @endif
                    </div>
                    <div class="parent" align="center">
                        <label class="title">WASTE TRANSFER NOTE</label>
                    </div>
                    <div class="ref">
                        <label>REF NO:
                            ZET/PQC/FM/WTN/{{ substr(date('Y'), -2) }}/{{ $pickup->pickup_id }}</label>
                    </div>
                    <table id="table">
                        <tr>
                            <td colspan="13">
                                <label class="form-label"><strong>PART A: WASTE GENERATOR</strong></label>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6"><b>Name of Company:</b> {{ $pickup->customer->name ?? '' }}</td>
                            <td colspan="7"><b>Site Location:</b> {{ $pickup->schedule->site->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <td colspan="7"></td>
                            <td colspan="6"><span style="color:red;font-weight:bold">Receiver use only
                                    (PART C)</span>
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
                                <td>{{ $index + 1 . '. ' . $pw->wasteType->name ?? '' }}</td>
                                <td>{{ $pw->container_number ?? '' }}</td>
                                <td>{{ $pw->wasteType->epa_waste_code ?? '' }}</td>
                                <td>{{ $pw->hazardClass->name ?? '' }}</td>
                                <td>{{ $pw->waste_received ?? '' }}</td>
                                <td>{{ $pw->waste_received_unit ?? '' }}</td>
                                <td>{{ $pw->waste_received_pcs ?? '' }}</td>
                                <td>{{ $pw->op_container_number ?? '' }}</td>
                                <td>{{ $pw->op_waste_received ?? '' }}</td>
                                <td>{{ $pw->op_waste_received_unit ?? '' }}</td>
                                <td>{{ $pw->op_waste_received_pcs ?? '' }}</td>
                                <td>{{ $pw->handlingDisposition->name ?? '' }}</td>
                                <td>{{ $pw->location->name ?? '' }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="13">I declare that the information provided in <span
                                    style="font-weight:bold">(PART A)</span> is correct and complete</td>
                        </tr>
                        <tr>
                            <td colspan="6"><b>Name of Company Rep.:</b>
                                {{ $pickup->companyRep->name ?? '' }}</td>

                            @if (isset($pickup->companyRep) && isset($pickup->companyRep->signature))
                                <td colspan="7"><b>Signature:</b>
                                    @if ($imageSrc['repSrc'] !== null)
                                        <img src="{{ $imageSrc['repSrc'] }}" height="50" width="150">
                                    @else
                                        N/A
                                    @endif
                                </td>
                            @else
                                <td colspan="7"><b>Signature:</b> N/A</td>
                            @endif
                        </tr>
                        <tr>
                            <td colspan="6"><b>Telephone:</b>
                                {{ $pickup->companyRep->phone ?? '' }}
                            </td>
                            <td colspan="7"><b>Date:</b> {{ $pickup->companyRep->created_at ?? '' }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="13" style="height:40px"></td>
                        </tr>
                        <tr>
                            <td colspan="13">
                                <label class="form-label"><strong>PART B: WASTE TRANSPORTER</strong></label>
                            </td>
                        </tr>
                        <tr>
                            @if (isset($pickup->wasteTransporter) && isset($pickup->wasteTransporter->transporter))
                                <td colspan="6"><b>Name of
                                        Transporter:</b>
                                    {{ $pickup->wasteTransporter->transporter->name ?? '' }}
                                </td>
                            @else
                                <td colspan="7"><b>Name of Transporter:</b> Zoil Services Limited</td>
                            @endif

                            @if (isset($pickup->wasteTransporter) && isset($pickup->wasteTransporter->vehicle))
                                <td colspan="12"><b>Vehicle No.:</b>
                                    {{ $pickup->wasteTransporter->vehicle->vehicle_number ?? '' }}</td>
                            @else
                                <td colspan="12"><b>Vehicle No.:</b> N/A</td>
                            @endif
                        </tr>
                        <tr>
                            @if (isset($pickup->wasteTransporter) && isset($pickup->wasteTransporter->driver))
                                <td colspan="6"><b>Driver Name:</b>
                                    {{ $pickup->wasteTransporter->driver->name ?? '' }}</td>
                            @else
                                <td colspan="6"><b>Driver Name:</b> N/A</td>
                            @endif

                            @if (isset($pickup->wasteTransporter) && isset($pickup->wasteTransporter->signature))
                                <td colspan="7"><b>Signature:</b>
                                    @if ($imageSrc['transporterSrc'] !== null)
                                        <img src="{{ $imageSrc['transporterSrc'] }}" height="50" width="150">
                                    @else
                                        N/A
                                    @endif
                                </td>
                            @else
                                <td colspan="7"><b>Signature:</b> N/A</td>
                            @endif
                        </tr>
                        <tr>
                            @if (isset($pickup->wasteTransporter) && isset($pickup->wasteTransporter->driver))
                                <td colspan="6"><b>Telephone:</b>
                                    {{ $pickup->wasteTransporter->driver->phone ?? '' }}</td>
                            @elseif (isset($pickup->wasteTransporter) && isset($pickup->wasteTransporter->transporter))
                                <td colspan="6"><b>Telephone:</b>
                                    {{ $pickup->wasteTransporter->transporter->phone ?? '' }}</td>
                            @else
                                <td colspan="6"><b>Telephone:</b> N/A</td>
                            @endif
                            <td colspan="7"><b>Date:</b>
                                {{ $pickup->wasteTransporter->created_at ?? '' }}</td>
                        </tr>
                        <tr>
                            <td colspan="13">
                                I declare that I have received the specified waste and quantities described
                                in <span style="font-weight:bold">PART A</span> for delivery to the intended
                                receiver and have verified that the information in <span style="font-weight:bold">PART
                                    A</span> is accurate and
                                complete.
                                <b>{{ $pickup->wasteTransporter->accuracy_decleration ?? '' }}</b>
                            </td>
                        </tr>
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
                            </td>
                        </tr>
                        <tr>
                            <th colspan="7">Waste Type</th>
                            <th colspan="6">Disposition Location</th>
                        </tr>
                        @foreach ($pickup->wasteReceiver as $index => $wr)
                            <tr>
                                <td colspan="7">{{ $wr->wasteType->name ?? 'N/A' }}</td>
                                <td colspan="6">{{ $wr->locationType->name ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="6"><b>Name:</b>
                                {{ $pickup->wasteReceiver->first()?->receivedBy->name ?? '' }}
                            </td>

                            @php
                                $wasteReceiverFirst = $pickup->wasteReceiver->first();
                            @endphp
                            @if (isset($wasteReceiverFirst) && isset($wasteReceiverFirst->signature))
                                <td colspan="7"><b>Signature:</b>
                                    @if ($imageSrc['receiverSrc'] !== null)
                                        <img src="{{ $imageSrc['receiverSrc'] }}" height="50" width="150">
                                    @else
                                        N/A
                                    @endif
                                </td>
                            @else
                                <td colspan="7"><b>Signature:</b> N/A</td>
                            @endif
                        </tr>
                        <tr>
                            <td colspan="6"><b>Telephone:</b>
                                {{ $pickup->wasteReceiver->first()?->receivedBy->phone ?? '' }}</td>
                            <td colspan="7"><b>Date:</b> {{ $pickup->wasteReceiver->first()?->created_at ?? '' }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="4">Waste Type</th>
                            <th colspan="4">Quantity</th>
                            <th colspan="5">Handling Disposition Location</th>
                        </tr>
                        @foreach ($pickup->wasteGenerator as $index => $pw)
                            <tr>
                                <td colspan="4">{{ $pw->wasteType->name ?? '' }}</td>
                                <td colspan="4">{{ $pw->waste_received ?? '' }}</td>
                                <td colspan="5">{{ $pw->location->name ?? '' }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="13">
                                I declare that I have received the specified waste and quantities described
                                in <span style="font-weight:bold">PART A</span> for delivery to the intended
                                receiver and have verified that the information in <span style="font-weight:bold">PART
                                    A</span> is accurate and
                                complete. <b>{{ $pickup->wasteReceiver->first()?->accuracy_decleration ?? '' }}</b>
                            </td>
                        </tr>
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
                            <td colspan="13"><b>Location:
                                </b>{{ $pickup->wasteDisposalTreatment->location->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <td colspan="6"><b>Date:
                                </b>{{ $pickup->wasteDisposalTreatment->created_at ?? '' }}
                            </td>

                            @if (isset($pickup->wasteDisposalTreatment) && isset($pickup->wasteDisposalTreatment->signature))
                                <td colspan="7"><b>Signature:</b>
                                    @if ($imageSrc['disposalTreatmentSrc'] !== null)
                                        <img src="{{ $imageSrc['disposalTreatmentSrc'] }}" height="50"
                                            width="150">
                                    @else
                                        N/A
                                    @endif
                                </td>
                            @else
                                <td colspan="7"><b>Signature:</b> N/A</td>
                            @endif
                        </tr>
                        <tr>
                            <th colspan="4">Waste Type</th>
                            <th colspan="4">Quantity</th>
                            <th colspan="5">Handling Disposition Location</th>
                        </tr>
                        @foreach ($pickup->wasteGenerator as $index => $pw)
                            <tr>
                                <td colspan="4">{{ $pw->wasteType->name ?? '' }}</td>
                                <td colspan="4">{{ $pw->waste_received ?? '' }}</td>
                                <td colspan="5">{{ $pw->location->name ?? '' }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="13">
                                <span style="color:red">THIS SECTION IS ONLY TO BE COMPLETED IF WASTE IS
                                    DISPOSED OFF AT THE
                                    LANDFILL</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6"><b>Name of authorized
                                    person:</b>
                                {{ $pickup->wasteDisposalTreatment->authorizedBy->name ?? 'N/A' }}
                            </td>
                            <td colspan="7"><b>Quantity Disposed:</b>
                                {{ $pickup->wasteDisposalTreatment->quantity_disposed ?? '' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
</body>

</html>
