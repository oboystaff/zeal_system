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
                                <table id="example4" class="display table table-striped" style="width: 100%">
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
                                        @foreach ($customWasteData as $index => $data)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $data['pickup_id'] }}</td>
                                                <td>{{ $data['customer_id'] }}</td>
                                                <td>{{ $data['name'] }}</td>
                                                <td>{{ $data['site'] }}</td>

                                                <td>{{ $data['waste_received_kg'] ?? '0.0' }}</td>


                                                <td>{{ $data['waste_received_m3'] ?? '0.0' }}</td>

                                                <td>{{ $data['waste_received_pcs'] ?? '0.0' }}</td>

                                                <td>{{ $data['transporter'] }}</td>

                                                <td>{{ $data['driver'] }}</td>

                                                <td>{{ $data['vehicle'] }}</td>

                                                <td>{{ $data['received_by'] }}</td>
                                                <td>{{ $data['receiving_location'] }}</td>

                                                <td>{{ $data['treatment_location'] }}</td>

                                                <td>{{ $data['disposal_location'] }}</td>

                                                <td>{{ $data['recorded_by'] }}</td>
                                                <td>{{ $data['recorded_date'] }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('pickups.show', $data['id']) }}"
                                                            title="View Pickup Details"
                                                            class="btn btn-primary shadow btn-xs sharp me-1"><i
                                                                class="fa fa-eye"></i></a>

                                                        <a href="{{ route('pickups.edit', $data['id']) }}"
                                                            title="Edit Pickup Details"
                                                            class="btn btn-warning shadow btn-xs sharp"><i
                                                                class="fa fa-pencil"></i></a>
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
