@extends('layouts.base')

@section('page-styles')
    <style>
        .label {
            display: flex;
            justify-content: center;
        }

        .label label {
            font-weight: bold;
        }
    </style>
@endsection

@section('page-content')
    <div class="row">

        <div class="col-xl-2 col-xxl-4 col-sm-6">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Registered Customers<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['registeredCustomer'] }}</p>
                        <span class="d-block mb-3 text-success">Total Registered Customers</span>
                        <a href="{{ route('customers.index', ['display' => 'all']) }}"
                            class="badge bg-primary text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-xxl-4 col-sm-4">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Registered Customers<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['activeCustomer'] }}</p>
                        <span class="d-block mb-3 text-success">Total Active Customers</span>
                        <a href="{{ route('customers.index', ['display' => 'active']) }}"
                            class="badge bg-purple text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-xxl-4 col-sm-4">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Registered Customers<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['inActiveCustomer'] }}</p>
                        <span class="d-block mb-3 text-success">Total Inactive Customers</span>
                        <a href="{{ route('customers.index', ['display' => 'inactive']) }}"
                            class="badge bg-danger text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>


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


        <div class="col-xl-2 col-xxl-4 col-sm-6">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Pending Pickups<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['weeklyPendingPickup'] }}</p>
                        <span class="d-block mb-3 text-success">Total Pending Pickup Count This Week</span>
                        <a href="{{ route('schedules.index', ['display' => 'weekly']) }}"
                            class="badge bg-primary text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-xxl-4 col-sm-4">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Pending Pickups<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['monthlyPendingPickup'] }}</p>
                        <span class="d-block mb-3 text-success">Total Pending Pickup Count This Month</span>
                        <a href="{{ route('schedules.index', ['display' => 'monthly']) }}"
                            class="badge bg-purple text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-xxl-4 col-sm-4">
            <div class="card crm-cart bg-default border-0">
                <div class="card-header border-0 pb-0">
                    <span class="text-success fs-16">Pending Pickups<i class="fa-solid fa-chevron-up ms-1"></i></span>
                </div>
                <div class="card-body">
                    <div class="crm-cart-data">
                        <p class="text-success">{{ $data['yearlyPendingPickup'] }}</p>
                        <span class="d-block mb-3 text-success">Total Pending Pickup Count This Year</span>
                        <a href="{{ route('schedules.index', ['display' => 'yearly']) }}"
                            class="badge bg-danger text-white border-0">View</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card dz-card" id="nav-pills-tabs">
                <div class="card-header flex-wrap border-0">
                    <h4 class="card-title">Pickup Trends</h4>
                </div>
                <div class="tab-content" id="myTabContent4">
                    <div class="tab-pane fade show active" id="NavPillsTabs" role="tabpanel"
                        aria-labelledby="home-tab4">
                        <div class="card-body pt-0">
                            <ul class="nav nav-pills justify-content-end mb-4">
                                <li class=" nav-item">
                                    <a href="#navpills2-1" class="nav-link active" data-bs-toggle="tab"
                                        aria-expanded="false">Daily</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#navpills2-2" class="nav-link" data-bs-toggle="tab"
                                        aria-expanded="false">Monthly</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div id="navpills2-1" class="tab-pane active">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div style="width: 100%; margin: auto;">
                                                <canvas id="dailyPickupChart"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="navpills2-2" class="tab-pane">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div style="width: 100%; margin: auto;">
                                                <canvas id="monthlyPickupChart"></canvas>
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

        <div class="col-xl-12">
            <div class="card dz-card" id="nav-pills-tabs">
                <div class="card-header flex-wrap border-0">
                    <h4 class="card-title">Waste Composition</h4>
                </div>
                <div class="tab-content" id="myTabContent4">
                    <div class="tab-pane fade show active" id="NavPillsTabs" role="tabpanel"
                        aria-labelledby="home-tab4">
                        <div class="card-body pt-0">
                            <ul class="nav nav-pills justify-content-end mb-4">
                                <li class=" nav-item">
                                    <a href="#navpills22-1" class="nav-link active" data-bs-toggle="tab"
                                        aria-expanded="false">Daily</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#navpills22-2" class="nav-link" data-bs-toggle="tab"
                                        aria-expanded="false">Monthly</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#navpills22-3" class="nav-link" data-bs-toggle="tab"
                                        aria-expanded="false">Yearly</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div id="navpills22-1" class="tab-pane active">
                                    <div class="row">
                                        <div class="mb-4 col-md-6">
                                            <canvas id="dailyPieChartKg" width="400" height="400"></canvas>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <canvas id="dailyPieChartM3" width="400" height="400"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div id="navpills22-2" class="tab-pane">
                                    <div class="row">
                                        <div class="mb-4 col-md-6">
                                            <canvas id="monthlyPieChartKg" width="400" height="400"></canvas>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <canvas id="monthlyPieChartM3" width="400" height="400"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div id="navpills22-3" class="tab-pane">
                                    <div class="row">
                                        <div class="mb-4 col-md-6">
                                            <canvas id="yearlyPieChartKg" width="400" height="400"></canvas>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <canvas id="yearlyPieChartM3" width="400" height="400"></canvas>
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
    <script src="{{ asset('assets/js/dashboard/dashboard.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard/crm.js') }}"></script>

    <script>
        $(document).ready(function() {

            const dailyChartDataKg = {
                labels: @json($data['wasteReceivedKg']->pluck('waste_type')),
                data: @json($data['wasteReceivedKg']->pluck('percentage')),
                elementId: 'dailyPieChartKg',
                chartTitle: 'Daily Waste Picked (kg)'
            };

            const dailyChartDataM3 = {
                labels: @json($data['wasteReceivedM3']->pluck('waste_type')),
                data: @json($data['wasteReceivedM3']->pluck('percentage')),
                elementId: 'dailyPieChartM3',
                chartTitle: 'Daily Waste Picked (m3)'
            };

            const monthlyChartDataKg = {
                labels: @json($data['wasteReceivedKgMonthly']->pluck('waste_type')),
                data: @json($data['wasteReceivedKgMonthly']->pluck('percentage')),
                elementId: 'monthlyPieChartKg',
                chartTitle: 'Monthly Waste Picked (kg)'
            };

            const monthlyChartDataM3 = {
                labels: @json($data['wasteReceivedM3Monthly']->pluck('waste_type')),
                data: @json($data['wasteReceivedM3Monthly']->pluck('percentage')),
                elementId: 'monthlyPieChartM3',
                chartTitle: 'Monthly Waste Picked (m3)'
            };

            const yearlyChartDataKg = {
                labels: @json($data['wasteReceivedKgYearly']->pluck('waste_type')),
                data: @json($data['wasteReceivedKgYearly']->pluck('percentage')),
                elementId: 'yearlyPieChartKg',
                chartTitle: 'Yearly Waste Picked (kg)'
            };

            const yearlyChartDataM3 = {
                labels: @json($data['wasteReceivedM3Yearly']->pluck('waste_type')),
                data: @json($data['wasteReceivedM3Yearly']->pluck('percentage')),
                elementId: 'yearlyPieChartM3',
                chartTitle: 'Yearly Waste Picked (m3)'
            };


            dailyChart();
            monthlyChart();
            pieChart(dailyChartDataKg);
            pieChart(dailyChartDataM3);
            pieChart(monthlyChartDataKg);
            pieChart(monthlyChartDataM3);
            pieChart(yearlyChartDataKg);
            pieChart(yearlyChartDataM3);

            function dailyChart() {
                var ctx = document.getElementById('dailyPickupChart').getContext('2d');
                var chartData = {
                    labels: @json(
                        $data['dailyPickupData']->pluck('date')->map(function ($date) {
                            return \Carbon\Carbon::parse($date)->format('Y-m-d');
                        })),
                    datasets: [{
                        label: 'Daily Pickup Trend',
                        data: @json($data['dailyPickupData']->pluck('total')),
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                };

                var dailyPickupChart = new Chart(ctx, {
                    type: 'line',
                    data: chartData,
                    options: {
                        scales: {
                            x: {
                                type: 'time',
                                time: {
                                    unit: 'day'
                                },
                                title: {
                                    display: true,
                                    text: 'Date'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Daily Pickup Trend'
                                }
                            }
                        }
                    }
                });
            }

            function monthlyChart() {
                var ctx = document.getElementById('monthlyPickupChart').getContext('2d');
                var labels = @json(array_keys($data['formattedData']->toArray()));
                var data = @json(array_values($data['formattedData']->toArray()));

                var chartData = {
                    labels: labels,
                    datasets: [{
                        label: 'Monthly Pickup Trend',
                        data: data,
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                };

                var monthlyPickupChart = new Chart(ctx, {
                    type: 'line',
                    data: chartData,
                    options: {
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Month'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Monthly Pickup Trend'
                                }
                            }
                        }
                    }
                });
            }

            function pieChart({
                labels,
                data,
                elementId,
                chartTitle
            }) {
                var ctx = document.getElementById(elementId).getContext('2d');

                var chartData = {
                    labels: labels,
                    datasets: [{
                        label: 'Waste Type Percentage',
                        data: data,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(255, 159, 64, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)'
                        ],
                        borderWidth: 1
                    }]
                };

                var options = {
                    responsive: false,
                    title: {
                        display: true,
                        text: chartTitle,
                        font: {
                            size: 20
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += context.raw.toFixed(2) + '%';
                                    return label;
                                }
                            }
                        },
                    }
                };

                new Chart(ctx, {
                    type: 'pie',
                    data: chartData,
                    options: options
                });
            }


        });
    </script>
@endsection
