@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-6 col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">View Vehicle</h4>
                    </div>

                    <div>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-primary btn-sm ms-2">Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        <form method="POST" action="{{ route('vehicles.store') }}">
                            @csrf

                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Vehicle Number</label>
                                    <input type="text" name="vehicle_number"
                                        class="form-control @error('vehicle_number') is-invalid @enderror"
                                        placeholder="Vehicle number" value="{{ $vehicle->vehicle_number }}" readonly>

                                    @error('vehicle_number')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Make</label>
                                    <input type="text" name="make"
                                        class="form-control @error('make') is-invalid @enderror" placeholder="Make"
                                        value="{{ $vehicle->make }}" readonly>

                                    @error('make')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Model</label>
                                    <input type="text" name="model"
                                        class="form-control @error('model') is-invalid @enderror" placeholder="Model"
                                        value="{{ $vehicle->model }}" readonly>

                                    @error('model')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Status</label>
                                    <input type="text" name="status"
                                        class="form-control @error('status') is-invalid @enderror" placeholder="status"
                                        value="{{ $vehicle->status }}" readonly>

                                    @error('status')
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
