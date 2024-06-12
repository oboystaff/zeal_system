@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card dz-card" id="accordion-four">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Customers</h4>
                    </div>

                    <div>
                        <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm ms-2">+ Add Customer</a>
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
                                            <th>Customer ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Contact Person</th>
                                            <th>Contact Person Phone</th>
                                            <th>Contact Person Email</th>
                                            <th>Status</th>
                                            <th>Recorded By</th>
                                            <th>Recorded Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($customers as $index => $customer)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $customer->customer_id }}</td>
                                                <td>{{ $customer->name }}</td>
                                                <td>{{ $customer->email }}</td>
                                                <td>{{ $customer->phone }}</td>
                                                <td>{{ $customer->contact_person_name ?? 'N/A' }}</td>
                                                <td>{{ $customer->contact_person_phone ?? 'N/A' }}</td>
                                                <td>{{ $customer->contact_person_email ?? 'N/A' }}</td>
                                                @if ($customer->status == 'Active')
                                                    <td><span
                                                            class="badge light badge-success">{{ $customer->status }}</span>
                                                    </td>
                                                @else
                                                    <td><span
                                                            class="badge light badge-danger">{{ $customer->status }}</span>
                                                    </td>
                                                @endif
                                                <td>{{ $customer->createdBy->name ?? '' }}</td>
                                                <td>{{ $customer->created_at }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('customers.show', $customer) }}" title="View"
                                                            class="btn btn-primary shadow btn-xs sharp me-1"><i
                                                                class="fa fa-eye"></i></a>
                                                        <a href="{{ route('customers.edit', $customer) }}" title="Edit"
                                                            class="btn btn-warning shadow btn-xs sharp me-1"><i
                                                                class="fa fa-pencil"></i></a>
                                                        <a href="{{ route('customers.statement', $customer) }}"
                                                            title="Statement" class="btn btn-success shadow btn-xs sharp"><i
                                                                class="fa-solid fa-book"></i></a>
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
