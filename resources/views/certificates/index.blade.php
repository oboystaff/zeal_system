@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Certificates</h4>
                    </div>
                </div>

                <input type="hidden" name="site_url" url="{{ route('certificates.site_url') }}">

                <div class="card-body">
                    <div class="basic-form">
                        <div class="row">
                            <div class="mb-4 col-md-4">
                                <label class="form-label">Certificate Month</label>
                                <select name="month" class="form-control">
                                    <option value="">Select Certificate Month</option>
                                    <option value="01">January</option>
                                    <option value="02">February</option>
                                    <option value="03">March</option>
                                    <option value="04">April</option>
                                    <option value="05">May</option>
                                    <option value="06">June</option>
                                    <option value="07">July</option>
                                    <option value="08">Auguest</option>
                                    <option value="09">September</option>
                                    <option value="10">October</option>
                                    <option value="11">November</option>
                                    <option value="12">December</option>
                                </select>
                            </div>

                            <div class="mb-4 col-md-4">
                                <label class="form-label">Company Name</label>
                                <select name="company" class="form-control">
                                    <option value="">Select Company Name</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->customer_id }}">
                                            {{ $company->name }} ({{ $company->customer_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4 col-md-4">
                                <label class="form-label">Site Name</label>
                                <select name="site" class="form-control">
                                    <option value="">Select Site Name</option>
                                    @foreach ($sites as $site)
                                        <option value="{{ $site->id }}">
                                            {{ $site->name }} ({{ $site->company->name ?? '' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <center>
                                <div class="mb-4 col-md-12">
                                    <button type="submit" class="btn btn-primary generate_report"
                                        style="width:200px">Generate
                                        Certificate</button>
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
                                                <th>Company Name</th>
                                                <th>Waste Description</th>
                                                <th>Quantity Received (kg)</th>
                                                <th>Quantity Received (m3)</th>
                                                <th>Treatment Option</th>
                                                <th>Action</th>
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
    <script src="{{ asset('assets/js/site.js?t=12345') }}"></script>
    <script>
        $(document).ready(function() {
            $('.generate_report').on('click', function(e) {
                e.preventDefault();

                var month = $('select[name="month"]').val();
                var company = $('select[name="company"]').val();
                var site = $('select[name="site"]').val();

                $('#example4').DataTable().destroy();

                $('#example4').DataTable({
                    processing: true,
                    serverSide: false,
                    ajax: {
                        url: "{{ route('certificates.data') }}",
                        data: {
                            month: month,
                            company: company,
                            site: site
                        }
                    },
                    columns: [{
                            data: null,
                            name: 'sn',
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'company_name',
                            name: 'company_name'
                        },
                        {
                            data: 'waste_type',
                            name: 'waste_type'
                        },
                        {
                            data: 'total_kg',
                            name: 'total_kg',
                            render: $.fn.dataTable.render.number(',', '.', 2)
                        },
                        {
                            data: 'total_m3',
                            name: 'total_m3',
                            render: $.fn.dataTable.render.number(',', '.', 2)
                        },
                        {
                            data: 'treatment_option',
                            name: 'treatment_option'
                        },
                        {
                            data: null,
                            render: function(row) {
                                let month = $('select[name="month"]').val();
                                let company = $('select[name="company"]').val();
                                let site = $('select[name="site"]').val();

                                let url = "{{ route('certificates.print') }}" +
                                    `?month=${month}&company=${company}&site=${site}`;

                                return `<a href="${url}" class="btn btn-sm btn-warning" target="_blank">View Certificate</a>`;
                            }
                        }
                    ],
                    language: {
                        paginate: {
                            next: '<i class="fa-solid fa-angle-right">',
                            previous: '<i class="fa-solid fa-angle-left">'
                        }
                    },
                    dom: 'lBfrtip',
                    buttons: [
                        'copyHtml5', 'excelHtml5', 'pdfHtml5', 'csvHtml5'
                    ]
                });
            });
        });
    </script>
@endsection
