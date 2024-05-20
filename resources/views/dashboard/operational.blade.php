@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">

        <div class="col-xl-2 col-xxl-4 col-sm-6">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Pickups<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['weeklyPickup'] }}</p>
                        <span class="d-block mb-3 text-success">Total Pickup Count This Week</span>
                        <a href="{{ route('dashboard.summary', ['display' => 'weekly']) }}"
                            class="badge bg-primary text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-xxl-4 col-sm-4">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Pickups<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['monthlyPickup'] }}</p>
                        <span class="d-block mb-3 text-success">Total Pickup Count This Month</span>
                        <a href="{{ route('dashboard.summary', ['display' => 'monthly']) }}"
                            class="badge bg-purple text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-xxl-4 col-sm-4">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Pickups<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['yearlyPickup'] }}</p>
                        <span class="d-block mb-3 text-success">Total Pickup Count This Year</span>
                        <a href="{{ route('dashboard.summary', ['display' => 'yearly']) }}"
                            class="badge bg-danger text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('page-scripts')
    <script src="{{ asset('assets/js/dashboard/dashboard.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard/crm.js') }}"></script>
@endsection
