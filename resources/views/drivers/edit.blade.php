@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-6 col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">Edit Driver</h4>
                    </div>

                    <div>
                        <a href="{{ route('drivers.index') }}" class="btn btn-primary btn-sm ms-2">Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        <form method="POST" action="{{ route('drivers.update', $driver) }}">
                            @csrf

                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" placeholder="Name"
                                        value="{{ $driver->name }}">

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror" placeholder="Phone"
                                        value="{{ $driver->phone }}">

                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">License Number</label>
                                    <input type="text" name="license_number"
                                        class="form-control @error('license_number') is-invalid @enderror"
                                        placeholder="License number" value="{{ $driver->license_number }}">

                                    @error('license_number')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">License Category</label>
                                    <select name="license_category"
                                        class="default-select form-control @error('license_category') is-invalid @enderror">
                                        <option disabled selected>Select License Category</option>
                                        <option value="A"
                                            {{ old('license_category', $driver->license_category ?? '') == 'A' ? 'selected' : '' }}>
                                            A
                                        </option>
                                        <option value="B"
                                            {{ old('license_category', $driver->license_category ?? '') == 'B' ? 'selected' : '' }}>
                                            B</option>
                                        <option value="C"
                                            {{ old('license_category', $driver->license_category ?? '') == 'C' ? 'selected' : '' }}>
                                            C</option>
                                        <option value="D"
                                            {{ old('license_category', $driver->license_category ?? '') == 'D' ? 'selected' : '' }}>
                                            D</option>
                                        <option value="E"
                                            {{ old('license_category', $driver->license_category ?? '') == 'E' ? 'selected' : '' }}>
                                            E</option>
                                        <option value="F"
                                            {{ old('license_category', $driver->license_category ?? '') == 'F' ? 'selected' : '' }}>
                                            F</option>
                                    </select>

                                    @error('license_category')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status"
                                        class="default-select form-control @error('status') is-invalid @enderror">
                                        <option disabled selected>Select Status</option>
                                        <option value="Active"
                                            {{ old('status', $driver->status ?? '') == 'Active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="InActive"
                                            {{ old('status', $driver->status ?? '') == 'InActive' ? 'selected' : '' }}>In
                                            Active</option>
                                    </select>

                                    @error('status')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
@endsection
