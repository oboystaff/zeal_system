@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-6 col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">Edit Customer</h4>
                    </div>

                    <div>
                        <a href="{{ route('customers.index') }}" class="btn btn-primary btn-sm ms-2">Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        <form method="POST" action="{{ route('customers.update', $customer) }}">
                            @csrf

                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" placeholder="Name"
                                        value="{{ $customer->name }}">

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Email Address" value="{{ $customer->email }}">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror" placeholder="Phone"
                                        value="{{ $customer->phone }}">

                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Contact Person Name</label>
                                    <input type="text" name="contact_person_name"
                                        class="form-control @error('contact_person_name') is-invalid @enderror"
                                        placeholder="Contact person name" value="{{ $customer->contact_person_name }}">

                                    @error('contact_person_name')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Contact Person Phone</label>
                                    <input type="text" name="contact_person_phone"
                                        class="form-control @error('contact_person_phone') is-invalid @enderror"
                                        placeholder="Contact person phone" value="{{ $customer->contact_person_phone }}">

                                    @error('contact_person_phone')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Contact Person Email</label>
                                    <input type="text" name="contact_person_email"
                                        class="form-control @error('contact_person_email') is-invalid @enderror"
                                        placeholder="Contact person email" value="{{ $customer->contact_person_email }}">

                                    @error('contact_person_email')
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
                                            {{ old('status', $customer->status ?? '') == 'Active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="InActive"
                                            {{ old('status', $customer->status ?? '') == 'InActive' ? 'selected' : '' }}>In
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
