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
    <div class="col-xl-12 ms-auto mt-xl-0 mt-4">
        <div class="row mt-4 ms-auto">
            <div class="row col-xl-9 ">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body ">
                            <div class="icon-box text-muted float-end">
                                <i class="fs-18 fa fa-users"></i>
                            </div>
                            <a href="{{ route('customers.index', ['display' => 'all']) }}">
                                <span class="fw-normal text-orange  mt-n2"><span class="fs-46">{{ $data['registeredCustomer'] }}</span> <span class="fs-14 fw-lighter ms-1">Customers</span></span>
                            </a>
                            <a href="{{ route('customers.index', ['display' => 'active']) }}">
                                <p class="mb-0 fs-12 fw-light text-green text-end"><span class="fs-16 fw-lighter ms-n2">{{ $data['activeCustomer'] }}</span> - active</p>
                            </a>
                            <a href="{{ route('customers.index', ['display' => 'inactive']) }}">
                                <p class="fs-12 fw-light text-muted text-end"><span class="fs-16 fw-lighter ms-n2">{{ $data['inActiveCustomer'] }}</span> - inactive</p>
                            </a>

                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body ">
                            <div class="icon-box text-muted float-end">
                                <i class="fs-18 fa fa-shopping-cart"></i>
                            </div>
                            <a href="{{ route('dashboard.summary', ['display' => 'weekly']) }}">
                                <span class="fw-normal text-green  mt-n2"><span class="fs-46">{{ $data['weeklyPickup'] }}</span> <span class="fs-14 fw-lighter ms-1">this week PickUps</span>
                                </span>
                            </a>
                            <a href="{{ route('dashboard.summary', ['display' => 'monthly']) }}">
                                <p class="mb-0 fs-12 fw-light text-black text-end"><span class="fs-16 fw-semibold ms-n2">{{ $data['monthlyPickup'] }}</span> - month pickups</p>
                            </a>
                            <a href="{{ route('dashboard.summary', ['display' => 'yearly']) }}">
                                <p class="fs-12 fw-light text-black text-end"><span class="fs-16 fw-semibold ms-n2">{{ $data['yearlyPickup'] }} </span> - year pickups</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body ">
                            <div class="icon-box text-muted float-end">
                                <i class="fs-18 fa fa-clock"></i>
                            </div>
                            <a href="{{ route('schedules.index', ['display' => 'weekly']) }}">
                                <span class="fw-normal text-red  mt-n2"><span class="fs-46">{{ $data['weeklyPendingPickup'] }}</span> <span class="fs-14 fw-lighter ms-1">pending this week</span>
                                </span>
                            </a>
                            <a href="{{ route('schedules.index', ['display' => 'monthly']) }}">
                                <p class="mb-0 fs-12 fw-light text-black text-end"><span class="fs-16 fw-semibold ms-n2">{{ $data['monthlyPendingPickup'] }}</span> - month pending</p>
                            </a>
                            <a href="{{ route('schedules.index', ['display' => 'yearly']) }}">
                                <p class="fs-12 fw-light text-black text-end"><span class="fs-16 fw-semibold ms-n2">{{ $data['yearlyPendingPickup'] }} </span> - year pending</p>
                            </a>
                        </div>
                    </div>
               </div>

         <div class=" ">
        <div class="col-xl-12">
            <div class="card dz-card" id="nav-pills-tabs">
                <div class="card-header flex-wrap border-0">
                    <h4 class="card-title">Pickup Trends</h4>

                            <ul class="nav nav-pills justify-content-end mt-n3">
                                <li class=" nav-item">
                                    <a href="#navpills2-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Daily</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#navpills2-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Monthly</a>
                                </li>
                            </ul>
                </div>
                <div class="tab-content" id="myTabContent4">
                    <div class="tab-pane fade show active" id="NavPillsTabs" role="tabpanel" aria-labelledby="home-tab4">
                        <div class="card-body pt-0">
                            <div class="tab-content">
                                <div id="navpills2-1" class="tab-pane active">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div style="width: 100%; ">
                                                <canvas id="dailyPickupChart" height="78"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="navpills2-2" class="tab-pane">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div style="width: 100%; ">
                                                <canvas id="monthlyPickupChart" height="78"></canvas>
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


                </div>
            </div>

            <div class="card col-xl-3 ms-2 bg-gradient-info">
                <div class=" mt-md-0 mt-4 ">
                        <div class="card-body text-center ">
                            <h4 class="text-primary"><span>Schedule this Week</span> <i class="fs-18 fa fa-bell"></i></h4>
                        </div>
                        <div class="table-responsive " style="height: 480px; overflow-y: auto;">
                            <table class="table  ">
                                <thead class="bg-gradient-info sticky-top">
                                    <tr class="text-info ">
                                        <th class="">
                                            Customer
                                        </th>
                                        <th class="text-right">
                                            Date
                                        </th>
                                        <th class="text-right">
                                             Status
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @foreach ($schedules as $schedule )
                                            <tr>
                                                <td>{{ $schedule->customer->name}}</td>
                                                <td>{{ $schedule->schedule_date}}</td>
                                                <td>{{ $schedule->status}}</td>
                                            </tr>
                                        @endforeach
                                </tbody>
                            </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card dz-card" id="nav-pills-tabs">
                <div class="card-header flex-wrap border-0">
                    <h4 class="text-Primary">Waste Composition</h4>

                            <ul class="nav nav-pills justify-content-end mb-4 float-end">
                                <li class=" nav-item">
                                    <a href="#navpills22-1" class="nav-link active" data-bs-toggle="tab" aria-expanded="false">Daily</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#navpills22-2" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Monthly</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#navpills22-3" class="nav-link" data-bs-toggle="tab" aria-expanded="false">Yearly</a>
                                </li>
                            </ul>
                </div>
                <div class="tab-content" id="myTabContent4">
                    <div class="tab-pane fade show active" id="NavPillsTabs" role="tabpanel" aria-labelledby="home-tab4">
                        <div class="card-body pt-0 mt-n4">
                            <div class="tab-content">
                                <div id="navpills22-1" class="tab-pane active">
                                    <div class="row">
                                        <div class="mb-4 col-md-6">
                                            <canvas id="dailyPieChartKg" width="300" height="300"></canvas>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <canvas id="dailyPieChartM3" width="300" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div id="navpills22-2" class="tab-pane">
                                    <div class="row">
                                        <div class="mb-4 col-md-6">
                                            <canvas id="monthlyPieChartKg" width="300" height="300"></canvas>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <canvas id="monthlyPieChartM3" width="300" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div id="navpills22-3" class="tab-pane">
                                    <div class="row">
                                        <div class="mb-4 col-md-6">
                                            <canvas id="yearlyPieChartKg" width="300" height="300"></canvas>
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <canvas id="yearlyPieChartM3" width="300" height="300"></canvas>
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
