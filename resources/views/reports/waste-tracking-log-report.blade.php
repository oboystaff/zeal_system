@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Waste Tracking Log Report</h4>
                    </div>
                </div>

                <input type="hidden" name="waste-tracking-report_url" url="{{ route('waste-tracking-reports.index') }}">
                <input type="hidden" name="waste-management-graph_url" url="{{ route('waste-management-reports.graph') }}">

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
                                <label class="form-label">Report Type</label>
                                <select class="form-select @error('report_type') is-invalid @enderror" id="report_type"
                                    name="report_type">
                                    <option value="1">Waste Tracking Log Report</option>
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
                                                <th>Date<br> Received</th>
                                                <th>Waste Description</th>
                                                <th>Driver picking the <br> waste</th>
                                                <th>Truck/Vehicle <br> number picking <br> the waste</th>
                                                <th>Source of Waste</th>
                                                <th>Collection <br> Address</th>
                                                <th>Waste WTN <br> Number</th>
                                                <th>GWC <br> Code</th>
                                                <th>Quantity(KG)</th>
                                                <th>Quantity(LTRS)</th>
                                                <th>Quantity(PCS)</th>
                                                <th>Waste <br> Management <br> Option</th>
                                                <th>Storage area <br> of Waste</th>
                                                <th>Date <br> Recycled/ <br> Treated/ <br> Disposed</th>
                                                <th>Quantity <br> Recycled/ <br> Treated/ <br> Disposed(KG)</th>
                                                <th>Quantity of <br> Waste Left to <br> be treated</th>
                                                <th>Final <br> Disposal Site</th>
                                                <th>Date taken to <br> final disposal <br> site</th>
                                                <th>Truck Taking the <br> waste to final <br> disposal site</th>
                                                <th>Waste <br> destruction <br> certificate <br> required</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>

                                <div style="display:none" id="summary">
                                    <table id="example5" class="display table table-striped" style="width: 100%">
                                        <thead>
                                            <tr>
                                                <th>S/N</th>
                                                <th>Waste Type</th>
                                                <th>Waste Picked (kg)</th>
                                                <th>Waste Picked (m3)</th>
                                                <th>Waste Picked (pcs)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th>
                                                <th id='title'></th>
                                                <th id='waste_picked_kg'></th>
                                                <th id='waste_picked_m3'></th>
                                                <th id='waste_picked_pcs'></th>
                                            </tr>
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
    <script src="{{ asset('assets/js/report/waste-tracking-log-report.js?t=' . time()) }}"></script>
@endsection
