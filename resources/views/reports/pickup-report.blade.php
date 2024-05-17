@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Pickup Report</h4>
                    </div>
                </div>

                <input type="hidden" name="pickup-report_url" url="{{ route('pickup-reports.index') }}">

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

                            {{-- <div class="col-md-6 mb-4">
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
                            </div> --}}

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
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                        </tfoot>
                                    </table>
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
    <script src="{{ asset('assets/js/report/pickup-report.js') }}"></script>
@endsection
