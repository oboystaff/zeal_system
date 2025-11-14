@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Schedule Report</h4>
                    </div>
                </div>

                <input type="hidden" name="schedule-report_url" url="{{ route('schedule-reports.index') }}">
                <input type="hidden" name="schedule-graph_url" url="{{ route('schedule-reports.graph') }}">

                <div class="card-body">
                    <div class="basic-form">
                        <div class="row">
                            <div class="mb-4 col-md-6">
                                <label class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control">
                            </div>

                            <div class="mb-4 col-md-6">
                                <label class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status"
                                    name="status">
                                    <option disabled selected>Select Status</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Picked">Picked</option>
                                    <option value="Transported">Transported</option>
                                    <option value="Treated">Treated</option>
                                    <option value="Disposed">Disposed</option>
                                    <option value="Cancelled">Cancelled</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Report Type</label>
                                <select class="form-select @error('report_type') is-invalid @enderror" id="report_type"
                                    name="report_type">
                                    <option value="1">Transporter Report</option>
                                    <option value="2">Summary Report</option>
                                </select>
                            </div>

                            <center>
                                <div class="mb-4 col-md-12">
                                    <button type="submit" class="btn btn-primary generate_report"
                                        style="width:200px">Generate
                                        Report</button>
                                </div>
                            </center>
                            <hr />
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="myTabContent-3">
                    <div class="tab-pane fade show active" id="withoutBorder" role="tabpanel" aria-labelledby="home-tab-3">
                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <div id="details">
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                        </tfoot>
                                    </table>
                                </div>

                                <div style="display:none" id="summary">
                                    <table id="example5" class="display table table-striped" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th>S/N</th>
                                                <th>Schedule Status</th>
                                                <th>Number of schedules</th>
                                                <th>Percentage (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                        </tfoot>
                                    </table>
                                </div>

                                <hr />
                                <div style="display:none" id="graph">
                                    <div class="row">
                                        <div class="mb-4 col-md-6 pie-chart">
                                            <canvas id="pie-chart" width="400" height="400"></canvas>
                                        </div>

                                        <div class="mb-4 col-md-6 bar-chart">
                                            <canvas id="bar-chart" width="400" height="400"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script src="{{ asset('assets/js/report/schedule-report.js?t=' . time()) }}"></script>
@endsection
