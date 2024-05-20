@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Pickups</h4>
                    </div>

                    {{-- <div>
                        <a href="{{ route('pickups.create') }}" class="btn btn-primary btn-sm ms-2">+ Add Customer</a>
                    </div> --}}
                </div>

                @if (session()->has('status'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <strong>{{ session('status') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"><span><i
                                    class="fa-solid fa-xmark"></i></span>
                        </button>
                    </div>
                @endif

                <div class="tab-content" id="myTabContent-3">
                    <div class="tab-pane fade show active" id="withoutBorder" role="tabpanel" aria-labelledby="home-tab-3">
                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table id="example4" class="display table" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th>S/N</th>
                                            <th>Pickup ID</th>
                                            <th>Customer ID</th>
                                            <th>Name</th>
                                            <th>Site</th>
                                            <th>Waste Picked (KG)</th>
                                            <th>Waste Picked (M3)</th>
                                            <th>Waste Picked (PCS)</th>
                                            <th>Transporter</th>
                                            <th>Driver</th>
                                            <th>Vehicle</th>
                                            <th>Received By</th>
                                            <th>Receiving Location</th>
                                            <th>Treatment Location</th>
                                            <th>Disposal Location</th>
                                            <th>Recorded By</th>
                                            <th>Recorded Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pickups as $index => $pickup)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $pickup->pickup_id }}</td>
                                                <td>{{ $pickup->customer_id }}</td>
                                                <td>{{ $pickup->customer->name ?? '' }}</td>
                                                <td>{{ $pickup->schedule->site->name ?? '' }}</td>

                                                @php
                                                    $total = 0;
                                                    $total_pcs = 0;
                                                @endphp

                                                @foreach ($pickup->wasteGenerator as $pwg)
                                                    @if (isset($pwg->waste_received_unit))
                                                        @if ($pwg->waste_received_unit == 'kg')
                                                            @php
                                                                $total += $pwg->waste_received;
                                                            @endphp

                                                            {{-- <td>{{ $total ?? '' }}</td> --}}
                                                            <td>Hello</td>
                                                        @else
                                                            <td>---</td>
                                                        @endif
                                                    @else
                                                        <td>N/A</td>
                                                    @endif
                                                @endforeach

                                                @if (isset($pickup->wasteGenerator->waste_received_unit))
                                                    @if ($pickup->wasteGenerator->waste_received_unit == 'm3')
                                                        <td>{{ $pickup->wasteGenerator->waste_received ?? '' }}</td>
                                                    @else
                                                        <td>---</td>
                                                    @endif
                                                @else
                                                    <td>N/A</td>
                                                @endif

                                                @foreach ($pickup->wasteGenerator as $pwg)
                                                    @php
                                                        $total_pcs += $pwg->waste_received_pcs;
                                                    @endphp

                                                    @if (isset($pwg->waste_received_pcs))
                                                        <td>{{ $total_pcs ?? '' }}</td>
                                                    @else
                                                        <td>---</td>
                                                    @endif
                                                @endforeach

                                                @if (isset($pickup->wasteTransporter->transporter))
                                                    <td>{{ $pickup->wasteTransporter->transporter->name ?? '' }}</td>
                                                @else
                                                    <td>---</td>
                                                @endif

                                                @if (isset($pickup->wasteTransporter->driver))
                                                    <td>{{ $pickup->wasteTransporter->driver->name ?? '' }}</td>
                                                @else
                                                    <td>---</td>
                                                @endif

                                                @if (isset($pickup->wasteTransporter->vehicle))
                                                    <td>{{ $pickup->wasteTransporter->vehicle->vehicle_number ?? '' }}</td>
                                                @else
                                                    <td>---</td>
                                                @endif

                                                <td>{{ $pickup->wasteReceiver->receivedBy->name ?? 'N/A' }}</td>
                                                <td>{{ $pickup->wasteReceiver->locationType->name ?? 'N/A' }}</td>

                                                @if (!isset($pickup->wasteDisposalTreatment->authorizedBy))
                                                    <td>{{ $pickup->wasteDisposalTreatment->location->name ?? '' }}</td>
                                                @else
                                                    <td>---</td>
                                                @endif

                                                @if (isset($pickup->wasteDisposalTreatment->authorizedBy))
                                                    <td>{{ $pickup->wasteDisposalTreatment->location->name ?? '' }}
                                                    </td>
                                                @else
                                                    <td>---</td>
                                                @endif

                                                <td>{{ $pickup->createdBy->name ?? '' }}</td>
                                                <td>{{ $pickup->created_at }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('pickups.show', $pickup) }}"
                                                            title="View Pickup Details"
                                                            class="btn btn-primary shadow btn-xs sharp me-1"><i
                                                                class="fa fa-eye"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
@endsection
