@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Schedules</h4>
                    </div>

                    <div>
                        <a href="{{ route('schedules.create') }}" class="btn btn-primary btn-sm ms-2">+ Add Schedule</a>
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
                                            <th>Schedule ID</th>
                                            <th>Customer ID</th>
                                            <th>Name</th>
                                            <th>Site</th>
                                            <th>Schedule Date</th>
                                            <th>Assigned Driver</th>
                                            <th>Status</th>
                                            <th>Recorded By</th>
                                            <th>Recorded Date</th>
                                            <th>Serviced Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($schedules as $index => $schedule)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $schedule->schedule_id }}</td>
                                                <td>{{ $schedule->customer_id }}</td>
                                                <td>{{ $schedule->customer->name ?? '' }}</td>
                                                <td>{{ $schedule->site->name ?? '' }}</td>
                                                <td>{{ $schedule->schedule_date }}</td>
                                                <td>{{ $schedule->assignedDriver->name ?? '' }}</td>
                                                <td>{{ $schedule->status }}</td>
                                                <td>{{ $schedule->createdBy->name ?? '' }}</td>
                                                <td>{{ $schedule->created_at }}</td>
                                                <td>{{ $schedule->pickup->wasteDisposalTreatment->created_at ?? 'N/A' }}
                                                </td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('schedules.show', $schedule) }}" title="View"
                                                            class="btn btn-primary shadow btn-xs sharp me-1"><i
                                                                class="fa fa-eye"></i></a>

                                                        <a href="{{ route('schedules.edit', $schedule) }}" title="Edit"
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
