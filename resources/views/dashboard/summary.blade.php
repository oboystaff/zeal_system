@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Pickup Summary</h4>
                    </div>

                    <div>
                        <a href="{{ route('dashboard.operational') }}" class="btn btn-primary btn-sm ms-2">Back</a>
                    </div>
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
                                            <th>Waste Type</th>
                                            <th>Waste Picked (kg)</th>
                                            <th>Waste Picked(m3)</th>
                                            <th>Waste Picked(pcs)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pickups as $index => $pickup)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $pickup->waste_type }}</td>
                                                <td>{{ $pickup->total_kg ?? '' }}</td>
                                                <td>{{ $pickup->total_m3 }}</td>
                                                <td>{{ $pickup->total_pcs }}</td>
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
