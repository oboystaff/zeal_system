@extends('layouts.base')

@section('page-styles')
    <style>
        #statement {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #statement td,
        #statement th {
            border: 1px solid #033a75;
            padding: 8px;
            text-align: center;
            font-size: 14px;
        }

        #statement tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #statement th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #033a75;
            color: white;
        }
    </style>
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Customer Statements</h4>
                    </div>

                    <div>
                        <a href="{{ route('customers.index') }}" class="btn btn-primary btn-sm ms-2">Back</a>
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
                            <label class="form-label">Client Name: {{ $customer->name }}</label><br />
                            <label class="form-label">Client ID: {{ $customer->customer_id }}</label><br />
                            <label class="form-label">State Date:
                                {{ \Carbon\Carbon::parse($customer->created_at)->format('Y-m-d') }} to End Date:
                                {{ $endDate ?? 'N/A' }}</label>

                            <div class="table-responsive" style="margin-top:20px;margin-bottom:50px">
                                <table id="statement" style="width: 100%">
                                    <tr>
                                        <th>S/N</th>
                                        <th>Date</th>
                                        <th>Total Quantity (kg)</th>
                                        <th>Total Quantity (m3)</th>
                                        <th>Total Quantity (pcs)</th>
                                        <th>Site</th>
                                        <th>Transporter</th>
                                        <th>Vehicle</th>
                                        <th>Company Rep</th>
                                        <th>Action</th>
                                    </tr>

                                    @foreach ($statements as $index => $statement)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $statement['pickup_date'] }}</td>
                                            <td>{{ $statement['waste_picked_kg'] }}</td>
                                            <td>{{ $statement['waste_picked_m3'] }}</td>
                                            <td>{{ $statement['waste_picked_pcs'] }}</td>
                                            <td>{{ $statement['site'] ?? '---' }}</td>
                                            <td>{{ $statement['transporter'] ?? '---' }}</td>
                                            <td>{{ $statement['vehicle'] ?? '---' }}</td>
                                            <td>{{ $statement['company_rep'] ?? '---' }}</td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="{{ route('pickups.show', $statement['id']) }}" title="View"
                                                        class="btn btn-warning btn-sm">View
                                                        Details</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>

                            <label class="form-label">Summary</label><br />
                            <table id="statement">
                                <thead>
                                    <tr>
                                        <th>Handling Disposition</th>
                                        <th>Waste Picked (kg)</th>
                                        <th>Waste Picked (m3)</th>
                                        <th>Waste Picked (pcs)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($wasteData as $data)
                                        <tr>
                                            <td>{{ $data['handling_disposition'] }}</td>
                                            <td>{{ $data['waste_picked_kg'] }}</td>
                                            <td>{{ $data['waste_picked_m3'] }}</td>
                                            <td>{{ $data['waste_picked_pcs'] }}</td>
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
@endsection

@section('page-scripts')
@endsection
