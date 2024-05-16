@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-6 col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Schedule</h4>
                    </div>

                    <div>
                        <a href="{{ route('schedules.index') }}" class="btn btn-primary btn-sm ms-2">Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        <form method="POST" action="{{ route('schedules.store') }}">
                            @csrf

                            <input type="hidden" name="customer_url" url="{{ route('ajax.customer') }}">

                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Customer ID</label>
                                    <div class="autocomplete">
                                        <input type="text" name="customer_id" id="customer_id"
                                            class="form-control @error('customer_id') is-invalid @enderror"
                                            placeholder="Customer ID" value="{{ $schedule->customer_id }}" readonly>

                                        @error('customer_id')
                                            <span class="invalid-feedback" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Customer Name</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" placeholder="Customer Name"
                                        value="{{ $schedule->customer->name ?? '' }}" readonly>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Site Location</label>
                                    <input type="text" name="site_id"
                                        class="form-control @error('site_id') is-invalid @enderror"
                                        placeholder="Site Location" value="{{ $schedule->site->name ?? '' }}" readonly>

                                    @error('site_id')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>


                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Schedule Date</label>
                                    <input type="text" name="schedule_date"
                                        class="form-control @error('schedule_date') is-invalid @enderror"
                                        placeholder="Schedule Date" value="{{ $schedule->schedule_date }}" readonly>

                                    @error('schedule_date')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>


                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Waste Type</label>
                                    <input type="text" name="waste_type_id"
                                        class="form-control @error('waste_type_id') is-invalid @enderror"
                                        placeholder="Schedule Date" value="{{ $schedule->wasteType->name ?? '' }}"
                                        readonly>

                                    @error('waste_type_id')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Waste Quantity</label>
                                    <input type="text" name="waste_quantity"
                                        class="form-control @error('waste_quantity') is-invalid @enderror"
                                        placeholder="Waste quantity" value="{{ $schedule->waste_quantity }}" readonly>

                                    @error('waste_quantity')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-12">
                                    <label class="form-label">Special Instructions/Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="4" cols="50"
                                        readonly>{{ $schedule->notes }}</textarea>

                                    @error('notes')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Assign Driver</label>
                                    <input type="text" name="assigned_driver"
                                        class="form-control @error('assigned_driver') is-invalid @enderror"
                                        placeholder="Assigned Driver" value="{{ $schedule->assignedDriver->name ?? '' }}"
                                        readonly>

                                    @error('assigned_driver')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Assign Vehicle</label>
                                    <input type="text" name="assigned_vehicle"
                                        class="form-control @error('assigned_vehicle') is-invalid @enderror"
                                        placeholder="Assigned Vehicle"
                                        value="{{ $schedule->assignedVehicle->vehicle_number ?? '' }}" readonly>

                                    @error('assigned_vehicle')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- <button type="submit" class="btn btn-primary">Submit</button> --}}
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
@endsection
