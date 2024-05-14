<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Zoil Waste Management System">
    <meta property="og:title" content="Zoil Waste Management System">
    <meta property="og:description" content="Zoil Waste Management System">
    <meta name="format-detection" content="telephone=no">

    <!-- PAGE TITLE HERE -->
    <title>Zoil Waste Management System</title>
    <!-- FAVICONS ICON -->
    {{-- <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}"> --}}

    <link href="{{ asset('assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.4/nouislider.min.css">
    <link href="{{ asset('assets/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/1.6.4/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css') }}"
        rel="stylesheet">

    <!-- tagify-css -->
    <link href="{{ asset('assets/vendor/tagify/dist/tagify.css') }}" rel="stylesheet">

    <!-- Style css -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    @yield('page-styles')
</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div>
            {{-- <img src="{{ asset('assets/images/pre.gif') }}" alt=""> --}}
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header" style="background: white;">
            <a href="javascript:void(0);" class="brand-logo">
                <span style="color: blue">
                    <i class="fa-solid fa-trash-can" style="margin-right: 5px"></i>Zoil W.M System
                </span>
            </a>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
        
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">

                        </div>
                        <div class="header-right d-flex align-items-center">
                            <ul class="navbar-nav">
                                <li class="nav-item dropdown notification_dropdown">
                                    <a class="nav-link bell dz-theme-mode" href="javascript:void(0);">
                                        <svg id="icon-light" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z"
                                                    fill="#000000" fill-rule="nonzero" />
                                                <path
                                                    d="M19.5,10.5 L21,10.5 C21.8284271,10.5 22.5,11.1715729 22.5,12 C22.5,12.8284271 21.8284271,13.5 21,13.5 L19.5,13.5 C18.6715729,13.5 18,12.8284271 18,12 C18,11.1715729 18.6715729,10.5 19.5,10.5 Z M16.0606602,5.87132034 L17.1213203,4.81066017 C17.7071068,4.22487373 18.6568542,4.22487373 19.2426407,4.81066017 C19.8284271,5.39644661 19.8284271,6.34619408 19.2426407,6.93198052 L18.1819805,7.99264069 C17.5961941,8.57842712 16.6464466,8.57842712 16.0606602,7.99264069 C15.4748737,7.40685425 15.4748737,6.45710678 16.0606602,5.87132034 Z M16.0606602,18.1819805 C15.4748737,17.5961941 15.4748737,16.6464466 16.0606602,16.0606602 C16.6464466,15.4748737 17.5961941,15.4748737 18.1819805,16.0606602 L19.2426407,17.1213203 C19.8284271,17.7071068 19.8284271,18.6568542 19.2426407,19.2426407 C18.6568542,19.8284271 17.7071068,19.8284271 17.1213203,19.2426407 L16.0606602,18.1819805 Z M3,10.5 L4.5,10.5 C5.32842712,10.5 6,11.1715729 6,12 C6,12.8284271 5.32842712,13.5 4.5,13.5 L3,13.5 C2.17157288,13.5 1.5,12.8284271 1.5,12 C1.5,11.1715729 2.17157288,10.5 3,10.5 Z M12,1.5 C12.8284271,1.5 13.5,2.17157288 13.5,3 L13.5,4.5 C13.5,5.32842712 12.8284271,6 12,6 C11.1715729,6 10.5,5.32842712 10.5,4.5 L10.5,3 C10.5,2.17157288 11.1715729,1.5 12,1.5 Z M12,18 C12.8284271,18 13.5,18.6715729 13.5,19.5 L13.5,21 C13.5,21.8284271 12.8284271,22.5 12,22.5 C11.1715729,22.5 10.5,21.8284271 10.5,21 L10.5,19.5 C10.5,18.6715729 11.1715729,18 12,18 Z M4.81066017,4.81066017 C5.39644661,4.22487373 6.34619408,4.22487373 6.93198052,4.81066017 L7.99264069,5.87132034 C8.57842712,6.45710678 8.57842712,7.40685425 7.99264069,7.99264069 C7.40685425,8.57842712 6.45710678,8.57842712 5.87132034,7.99264069 L4.81066017,6.93198052 C4.22487373,6.34619408 4.22487373,5.39644661 4.81066017,4.81066017 Z M4.81066017,19.2426407 C4.22487373,18.6568542 4.22487373,17.7071068 4.81066017,17.1213203 L5.87132034,16.0606602 C6.45710678,15.4748737 7.40685425,15.4748737 7.99264069,16.0606602 C8.57842712,16.6464466 8.57842712,17.5961941 7.99264069,18.1819805 L6.93198052,19.2426407 C6.34619408,19.8284271 5.39644661,19.8284271 4.81066017,19.2426407 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                            </g>
                                        </svg>
                                        <svg id="icon-dark" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M12.0700837,4.0003006 C11.3895108,5.17692613 11,6.54297551 11,8 C11,12.3948932 14.5439081,15.9620623 18.9299163,15.9996994 C17.5467214,18.3910707 14.9612535,20 12,20 C7.581722,20 4,16.418278 4,12 C4,7.581722 7.581722,4 12,4 C12.0233848,4 12.0467462,4.00010034 12.0700837,4.0003006 Z"
                                                    fill="#000000" />
                                            </g>
                                        </svg>
                                    </a>
                                </li>

                                <li class="nav-item ps-3">
                                    <div class="dropdown header-profile2">
                                        <a class="nav-link" href="javascript:void(0);" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="header-info2 d-flex align-items-center">
                                                <div class="header-media">
                                                    <img src="{{ asset('assets/images/user.jpg') }}" alt="">
                                                </div>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end" style="">
                                            <div class="card border-0 mb-0">
                                                <div class="card-header py-2">
                                                    <div class="products">
                                                        <img src="{{ asset('assets/images/user.jpg') }}"
                                                            class="avatar avatar-md" alt="">
                                                        <div>
                                                            <h6>{{ request()->user()->name }}</h6>
                                                            <span>Application User</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-footer px-0 py-2">

                                                    <a href="javascript:void(0);" class="dropdown-item ai-icon"
                                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="18"
                                                            height="18" viewBox="0 0 24 24" fill="none"
                                                            stroke="var(--primary)" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                                            <polyline points="16 17 21 12 16 7"></polyline>
                                                            <line x1="21" y1="12" x2="9"
                                                                y2="12"></line>
                                                        </svg>
                                                        <span class="ms-2">Logout </span>
                                                    </a>

                                                    <form id="logout-form" action="{{ route('auth.logout') }}"
                                                        method="GET" class="d-none">
                                                        @csrf
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="deznav">
            <div class="deznav-scroll">
                <ul class="metismenu" id="menu">
                    {{-- <li class="menu-title">YOUR COMPANY</li> --}}
                    {{-- @canany(['dashboards.operational']) --}}
                    <li><a class="has-arrow" href="javascript:void(0);" aria-expanded="false">
                            <div class="menu-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9.13478 20.7733V17.7156C9.13478 16.9351 9.77217 16.3023 10.5584 16.3023H13.4326C13.8102 16.3023 14.1723 16.4512 14.4393 16.7163C14.7063 16.9813
                                                                        14.8563 17.3408 14.8563 17.7156V20.7733C14.8539 21.0978 14.9821 21.4099 15.2124
                                                                        21.6402C15.4427 21.8705 15.756 22 16.0829 22H18.0438C18.9596 22.0024 19.8388 21.6428
                                                                        20.4872 21.0008C21.1356 20.3588 21.5 19.487 21.5 18.5778V9.86686C21.5 9.13246 21.1721
                                                                        8.43584 20.6046 7.96467L13.934 2.67587C12.7737 1.74856 11.1111 1.7785 9.98539 2.74698L3.46701
                                                                        7.96467C2.87274 8.42195 2.51755 9.12064 2.5 9.86686V18.5689C2.5 20.4639 4.04738 22 5.95617
                                                                        22H7.87229C8.55123 22 9.103 21.4562 9.10792 20.7822L9.13478 20.7733Z"
                                        fill="#90959F" />
                                </svg>
                            </div>
                            <span class="nav-text">Dashboard</span>
                        </a>
                        <ul aria-expanded="false">
                            @can('dashboards.operational')
                                <li><a href="{{ route('dashboard.operational') }}">Operational</a></li>
                            @endcan
                        </ul>
                    </li>
                    {{-- @endcanany --}}

                    {{-- @canany(['waste-receives.view', 'waste-categories.view', 'waste-segregations.view']) --}}
                    <li><a href="javascript:void(0);" class="has-arrow " aria-expanded="false">
                            <div class="menu-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g opacity="0.5">
                                        <path opacity="0.4"
                                            d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018
                                                                                        17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618
                                                                                        21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942
                                                                                        21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472
                                                                                        21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982
                                                                                        19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302
                                                                                        13.1445 21.9902 11.0785H2.00018Z"
                                            fill="white" />
                                        <path d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954
                                                                                        17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454
                                                                                        14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702
                                                                                        11.2454 15.3842Z"
                                            fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333
                                                                                        14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031
                                                                                        11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294
                                                                                        9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063
                                                                                        4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903
                                                                                        12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554
                                                                                        14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343
                                                                                        15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994
                                                                                        11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863
                                                                                        3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203
                                                                                        3.9604 13.9583 3.5004 13.2863 3.5004Z" fill="white" />
                                    </g>
                                </svg>
                            </div>
                            <span class="nav-text">Customer Mgnt</span>
                        </a>
                        <ul aria-expanded="false">

                            {{-- @can('waste-receives.view') --}}
                            <li><a href="{{ route('companies.index') }}">View Companies</a></li>
                            {{-- @endcan --}}

                            {{-- @can('waste-receives.view') --}}
                            <li><a href="{{ route('sites.index') }}">View Sites</a></li>
                            {{-- @endcan --}}

                            {{-- @can('waste-categories.view') --}}
                            <li><a href="{{ route('customers.index') }}">View Customers</a></li>
                            {{-- @endcan --}}
                        </ul>
                    </li>
                    {{-- @endcanany --}}

                    {{-- @canany(['energy-consumptions.view', 'energy-purchases.view']) --}}
                    <li><a href="javascript:void(0);" class="has-arrow " aria-expanded="false">
                            <div class="menu-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g opacity="0.5">
                                        <path opacity="0.4"
                                            d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018
                                                                                                                        17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618
                                                                                                                        21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942
                                                                                                                        21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472
                                                                                                                        21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982
                                                                                                                        19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302
                                                                                                                        13.1445 21.9902 11.0785H2.00018Z"
                                            fill="white" />
                                        <path
                                            d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954
                                                                                                                        17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454
                                                                                                                        14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702
                                                                                                                        11.2454 15.3842Z"
                                            fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333
                                                                                                                        14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031
                                                                                                                        11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294
                                                                                                                        9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063
                                                                                                                        4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903
                                                                                                                        12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554
                                                                                                                        14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343
                                                                                                                        15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994
                                                                                                                        11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863
                                                                                                                        3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203
                                                                                                                        3.9604 13.9583 3.5004 13.2863 3.5004Z"
                                            fill="white" />
                                    </g>
                                </svg>
                            </div>
                            <span class="nav-text">Personnel Mgnt</span>
                        </a>
                        <ul aria-expanded="false">
                            {{-- @can('energy-consumptions.view') --}}
                            <li><a href="{{ route('drivers.index') }}">View Drivers</a></li>
                            {{-- @endcan --}}

                            {{-- @can('energy-consumptions.view') --}}
                            <li><a href="{{ route('vehicles.index') }}">View Vehicles</a></li>
                            {{-- @endcan --}}

                            {{-- @can('energy-purchases.view') --}}
                            <li><a href="{{ route('transporters.index') }}">View Transporters</a>
                            </li>
                            {{-- @endcan --}}

                        </ul>
                    </li>
                    {{-- @endcanany --}}

                    @canany(['fuel-types.view', 'machine-types.view', 'fuel-consumptions.view', 'fuel-purchases.view'])
                        <li><a href="javascript:void(0);" class="has-arrow " aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.5">
                                            <path opacity="0.4"
                                                d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018
                                                                                                                                                        17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618
                                                                                                                                                        21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942
                                                                                                                                                        21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472
                                                                                                                                                        21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982
                                                                                                                                                19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302
                                                                                                                                                        13.1445 21.9902 11.0785H2.00018Z"
                                                fill="white" />
                                            <path
                                                d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954
                                                                                                                                                    17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454
                                                                                                                                                    14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702
                                                                                                                                                    11.2454 15.3842Z"
                                                fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333
                                                                                                                                                    14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031
                                                                                                                                                    11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294
                                                                                                                                                    9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063
                                                                                                                                                    4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903
                                                                                                                                                    12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554
                                                                                                                                                    14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343
                                                                                                                                                    15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994
                                                                                                                                                    11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863
                                                                                                                                                    3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203
                                                                                                                                                    3.9604 13.9583 3.5004 13.2863 3.5004Z"
                                                fill="white" />
                                        </g>
                                    </svg>
                                </div>
                                <span class="nav-text">Fuel Management</span>
                            </a>
                            <ul aria-expanded="false">
                                @can('fuel-types.view')
                                    <li><a href="{{ route('fuel-types.index') }}">View Fuel Types</a></li>
                                @endcan

                                @can('machine-types.view')
                                    <li><a href="{{ route('machine-types.index') }}">View Machine Types</a></li>
                                @endcan

                                @can('fuel-consumptions.view')
                                    <li><a href="{{ route('fuel-consumptions.index') }}">View Fuel Consumptions (Pending)</a>
                                    </li>
                                @endcan

                                @can('fuel-consumptions.view')
                                    <li><a href="{{ route('fuel-consumptions.index-approve') }}">View Fuel Consumptions
                                            (Approved)</a>
                                    </li>
                                @endcan

                                @can('fuel-purchases.view')
                                    <li><a href="{{ route('fuel-purchases.index') }}">View Fuel Purchases (Pending)</a></li>
                                @endcan

                                @can('fuel-purchases.view')
                                    <li><a href="{{ route('fuel-purchases.index-approve') }}">View Fuel Purchases
                                            (Approved)</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    @canany(['compost-types.view', 'composts.view'])
                        <li><a href="javascript:void(0);" class="has-arrow " aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.5">
                                            <path opacity="0.4"
                                                d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018
                                                                                                                                                                                17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618
                                                                                                                                                                                21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942
                                                                                                                                                                                21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472
                                                                                                                                                                                21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982
                                                                                                                                                                        19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302
                                                                                                                                                                                13.1445 21.9902 11.0785H2.00018Z"
                                                fill="white" />
                                            <path
                                                d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        11.2454 15.3842Z"
                                                fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333
                                                                                                                                                                14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031
                                                                                                                                                                11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294
                                                                                                                                                                9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063
                                                                                                                                                                4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903
                                                                                                                                                                12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554
                                                                                                                                                                14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343
                                                                                                                                                                15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994
                                                                                                                                                                11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863
                                                                                                                                                                3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203
                                                                                                                                                                3.9604 13.9583 3.5004 13.2863 3.5004Z"
                                                fill="white" />
                                        </g>
                                    </svg>
                                </div>
                                <span class="nav-text">Compost Mgmt.</span>
                            </a>
                            <ul aria-expanded="false">
                                @can('compost-types.view')
                                    <li><a href="{{ route('compost-types.index') }}">View Compost Types</a></li>
                                @endcan

                                @can('composts.view')
                                    <li><a href="{{ route('composts.index') }}">View Compost (Pending)</a></li>
                                @endcan

                                @can('composts.view')
                                    <li><a href="{{ route('composts.index-approve') }}">View Compost (Approved)</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan

                    @canany(['reject-types.view', 'rejects.view'])
                        <li><a href="javascript:void(0);" class="has-arrow " aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.5">
                                            <path opacity="0.4"
                                                d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018
                                                                                                                                                                17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618
                                                                                                                                                                21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942
                                                                                                                                                                21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472
                                                                                                                                                                21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982
                                                                                                                                                        19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302
                                                                                                                                                                13.1445 21.9902 11.0785H2.00018Z"
                                                fill="white" />
                                            <path
                                                d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954
                                                                                                                                            17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454
                                                                                                                                            14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702
                                                                                                                                            11.2454 15.3842Z"
                                                fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333
                                                                                                                                            14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031
                                                                                                                                            11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294
                                                                                                                                            9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063
                                                                                                                                            4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903
                                                                                                                                            12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554
                                                                                                                                            14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343
                                                                                                                                            15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994
                                                                                                                                            11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863
                                                                                                                                            3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203
                                                                                                                                            3.9604 13.9583 3.5004 13.2863 3.5004Z"
                                                fill="white" />
                                        </g>
                                    </svg>
                                </div>
                                <span class="nav-text">Reject Management</span>
                            </a>
                            <ul aria-expanded="false">
                                {{-- @can('reject-types.view')
                                    <li><a href="{{ route('reject-types.index') }}">View Reject Types</a></li>
                                @endcan --}}

                                @can('rejects.view')
                                    <li><a href="{{ route('rejects.index') }}">View Rejects (Pending)</a></li>
                                @endcan

                                @can('rejects.view')
                                    <li><a href="{{ route('rejects.index-approve') }}">View Rejects (Approved)</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    @canany(['reports.view'])
                        <li><a href="javascript:void(0);" class="has-arrow " aria-expanded="false">
                                <div class="menu-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.5">
                                            <path opacity="0.4"
                                                d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018
                                                                                                                                                        17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618
                                                                                                                                                        21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942
                                                                                                                                                        21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472
                                                                                                                                                        21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982
                                                                                                                                                19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302
                                                                                                                                                        13.1445 21.9902 11.0785H2.00018Z"
                                                fill="white" />
                                            <path
                                                d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954
                                                                                                                                                    17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454
                                                                                                                                                    14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702
                                                                                                                                                    11.2454 15.3842Z"
                                                fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333
                                                                                                                                                        14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031
                                                                                                                                                        11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294
                                                                                                                                                        9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063
                                                                                                                                                        4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903
                                                                                                                                                        12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554
                                                                                                                                                        14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343
                                                                                                                                                        15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994
                                                                                                                                                        11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863
                                                                                                                                                        3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203
                                                                                                                                                        3.9604 13.9583 3.5004 13.2863 3.5004Z"
                                                fill="white" />
                                        </g>
                                    </svg>
                                </div>
                                <span class="nav-text">Reports</span>
                            </a>
                            <ul aria-expanded="false">
                                @can('reports.view')
                                    <li><a href="{{ route('waste-received-reports.index') }}">Waste Received</a></li>
                                    <li><a href="{{ route('waste-segregation-reports.index') }}">Waste Segregation</a></li>
                                    <li><a href="{{ route('energy-consumption-reports.index') }}">Energy Consumption</a></li>
                                    <li><a href="{{ route('energy-purchase-reports.index') }}">Energy Purchase</a></li>
                                    <li><a href="{{ route('fuel-consumption-reports.index') }}">Fuel Consumption</a></li>
                                    <li><a href="{{ route('fuel-purchase-reports.index') }}">Fuel Purchase</a></li>
                                    <li><a href="{{ route('compost-reports.index') }}">Compost</a></li>
                                    <li><a href="{{ route('reject-reports.index') }}">Rejects</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    {{-- @canany(['users.view', 'roles.view', 'permissions.view']) --}}
                    <li><a href="javascript:void(0);" class="has-arrow " aria-expanded="false">
                            <div class="menu-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g opacity="0.5">
                                        <path opacity="0.4" d="M2.00018 11.0785C2.05018 13.4165 2.19018 17.4155 2.21018
                                                                                17.8565C2.28118 18.7995 2.64218 19.7525 3.20418 20.4245C3.98618
                                                                                21.3675 4.94918 21.7885 6.29218 21.7885C8.14818 21.7985 10.1942
                                                                                21.7985 12.1812 21.7985C14.1762 21.7985 16.1122 21.7985 17.7472
                                                                                21.7885C19.0712 21.7885 20.0642 21.3565 20.8362 20.4245C21.3982
                                                                                19.7525 21.7592 18.7895 21.8102 17.8565C21.8302 17.4855 21.9302
                                                                                13.1445 21.9902 11.0785H2.00018Z"
                                            fill="white" />
                                        <path d="M11.2454 15.3842V16.6782C11.2454 17.0922 11.5814 17.4282 11.9954
                                                                                17.4282C12.4094 17.4282 12.7454 17.0922 12.7454 16.6782V15.3842C12.7454
                                                                                14.9702 12.4094 14.6342 11.9954 14.6342C11.5814 14.6342 11.2454 14.9702
                                                                                11.2454 15.3842Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.2113 14.5564C10.1113 14.9194 9.7623 15.1514 9.38431 15.1014C6.8333
                                                                                14.7454 4.39531 13.8404 2.33731 12.4814C2.12631 12.3434 2.00031 12.1074 2.00031
                                                                                11.8554V8.3894C2.00031 6.2894 3.71231 4.5814 5.81731 4.5814H7.78431C7.97231 3.1294
                                                                                9.20231 2.0004 10.7043 2.0004H13.2863C14.7873 2.0004 16.0183 3.1294 16.2063
                                                                                4.5814H18.1833C20.2823 4.5814 21.9903 6.2894 21.9903 8.3894V11.8554C21.9903
                                                                                12.1074 21.8633 12.3424 21.6543 12.4814C19.5923 13.8464 17.1443 14.7554
                                                                                14.5763 15.1104C14.5413 15.1154 14.5073 15.1174 14.4733 15.1174C14.1343
                                                                                15.1174 13.8313 14.8884 13.7463 14.5524C13.5443 13.7564 12.8213 13.1994
                                                                                11.9903 13.1994C11.1483 13.1994 10.4333 13.7444 10.2113 14.5564ZM13.2863
                                                                                3.5004H10.7043C10.0313 3.5004 9.46931 3.9604 9.30131 4.5814H14.6883C14.5203
                                                                                3.9604 13.9583 3.5004 13.2863 3.5004Z"
                                            fill="white" />
                                    </g>
                                </svg>
                            </div>
                            <span class="nav-text">Settings</span>
                        </a>
                        <ul aria-expanded="false">
                            {{-- @can('users.view') --}}
                            <li><a href="{{ route('users.index') }}">View Users</a></li>
                            {{-- @endcan --}}

                            @can('roles.view')
                                <li><a href="{{ route('roles.index') }}">View Roles</a></li>
                            @endcan

                            @can('permissions.view')
                                <li><a href="{{ route('permissions.index') }}">View Permissions</a></li>
                            @endcan
                        </ul>
                    </li>
                    {{-- @endcanany --}}
                </ul>
            </div>
        </div>

        <!--**********************************
                            Content body start
                        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">

                @yield('page-content')

            </div>
        </div>
        <!--**********************************
                            Content body end
                        ***********************************-->


        <!--**********************************
                            Footer start
                        ***********************************-->
        <div class="footer">
            <div class="copyright">
                <p>Copyright © Developed by <a href="https://nerasolgh.com/" target="_blank">Nerasol Ghana
                        Limited</a> <?php echo date('Y'); ?>
                </p>
            </div>
        </div>
        <!--**********************************
                            Footer end
                        ***********************************-->

        <!--**********************************
                           Support ticket button start
                        ***********************************-->

        <!--**********************************
                           Support ticket button end
                        ***********************************-->


    </div>
    <!--**********************************
                        Main wrapper end
                    ***********************************-->

    <!--**********************************
                        Scripts
                    ***********************************-->
    <!-- Required vendors -->
    <script src="{{ asset('assets/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/apexchart/apexchart.js') }}"></script>

    <!-- Dashboard 1 -->
    <script src="{{ asset('assets/js/dashboard/dashboard-1.js') }}"></script>
    <script src="{{ asset('assets/vendor/draggable/draggable.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/js/swiper-bundle.min.js') }}"></script>


    <!-- tagify -->
    <script src="{{ asset('assets/vendor/tagify/dist/tagify.js') }}"></script>

    <script src="{{ asset('assets/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/js/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins-init/datatables.init.js') }}"></script>

    <!-- Apex Chart -->

    <script src="{{ asset('assets/vendor/bootstrap-datetimepicker/js/moment.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js') }}"></script>


    <!-- Vectormap -->
    <script src="{{ asset('assets/vendor/jqvmap/js/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jqvmap/js/jquery.vmap.world.js') }}"></script>
    <script src="{{ asset('assets/vendor/jqvmap/js/jquery.vmap.usa.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script src="{{ asset('assets/js/deznav-init.js') }}"></script>
    <script src="{{ asset('assets/js/demo.js') }}"></script>
    <script src="{{ asset('assets/js/styleSwitcher.js') }}"></script>
    @yield('page-scripts')
</body>

</html>
