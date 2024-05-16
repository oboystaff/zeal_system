@extends('layouts.base')

@section('page-styles')
    <style>
        /*the container must be positioned relative:*/
        .autocomplete {
            position: relative;
        }

        .autocomplete-items {
            position: absolute;
            border: 1px solid #d4d4d4;
            border-bottom: none;
            border-top: none;
            z-index: 99;
            /*position the autocomplete items to be the same width as the container:*/
            top: 100%;
            left: 0;
            right: 0;
        }

        .autocomplete-items div {
            padding: 10px;
            cursor: pointer;
            background-color: #fff;
            border-bottom: 1px solid #d4d4d4;
        }

        /*when hovering an item:*/
        .autocomplete-items div:hover {
            background-color: #e9e9e9;
        }

        /*when navigating through the items using the arrow keys:*/
        .autocomplete-active {
            background-color: DodgerBlue !important;
            color: #ffffff;
        }
    </style>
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
                        <form method="POST" action="{{ route('schedules.update', $schedule) }}">
                            @csrf

                            <input type="hidden" name="customer_url" url="{{ route('ajax.customer') }}">

                            <div class="row">
                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Customer ID</label>
                                    <div class="autocomplete">
                                        <input type="text" name="customer_id" id="customer_id"
                                            class="form-control @error('customer_id') is-invalid @enderror"
                                            placeholder="Customer ID" value="{{ $schedule->customer_id }}">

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
                                    <select class="default-select form-control @error('site_id') is-invalid @enderror"
                                        id="site_id" name="site_id">
                                        <option disabled selected>Select Site Name</option>
                                        @foreach ($sites as $site)
                                            <option value="{{ $site->id }}"
                                                {{ old('site_id', $schedule->site_id ?? '') == $site->id ? 'selected' : '' }}>
                                                {{ $site->name }}</option>
                                        @endforeach
                                    </select>

                                    @error('site_id')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>


                                <div class="mb-4 col-md-6">
                                    <div class="row">
                                        <div class="mb-4 col-md-6">
                                            <label class="form-label">Schedule Date</label>
                                            <input type="date" name="schedule_date"
                                                class="form-control @error('schedule_date') is-invalid @enderror"
                                                value="{{ isset($scheduleDate) ? $scheduleDate[0] : '' }}">

                                            @error('schedule_date')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="mb-4 col-md-6">
                                            <label class="form-label">Schedule Time</label>
                                            <input type="time" name="schedule_time"
                                                class="form-control @error('schedule_time') is-invalid @enderror"
                                                value="{{ isset($scheduleDate) ? $scheduleDate[1] : '' }}">

                                            @error('schedule_time')
                                                <span class="invalid-feedback" role="alert">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Waste Type</label>
                                    <select class="default-select form-control @error('waste_type_id') is-invalid @enderror"
                                        id="waste_type_id" name="waste_type_id">
                                        <option disabled selected>Select Waste Type</option>
                                        @foreach ($wasteTypes as $wasteType)
                                            <option value="{{ $wasteType->id }}"
                                                {{ old('waste_type_id', $schedule->waste_type_id ?? '') == $wasteType->id ? 'selected' : '' }}>
                                                {{ $wasteType->name }}
                                            </option>
                                        @endforeach
                                    </select>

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
                                        placeholder="Waste quantity" value="{{ $schedule->waste_quantity }}">

                                    @error('waste_quantity')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-12">
                                    <label class="form-label">Special Instructions/Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" rows="4" cols="50">{{ $schedule->notes }}</textarea>

                                    @error('notes')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Assign Driver</label>
                                    <select
                                        class="default-select form-control @error('assigned_driver') is-invalid @enderror"
                                        id="assigned_driver" name="assigned_driver">
                                        <option disabled selected>Select Driver</option>
                                        @foreach ($drivers as $driver)
                                            <option value="{{ $driver->id }}"
                                                {{ old('assigned_driver', $schedule->assigned_driver ?? '') == $driver->id ? 'selected' : '' }}>
                                                {{ $driver->name }} | {{ $driver->driver_id }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('assigned_driver')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-4 col-md-6">
                                    <label class="form-label">Assign Vehicle</label>
                                    <select
                                        class="default-select form-control @error('assigned_vehicle') is-invalid @enderror"
                                        id="assigned_vehicle" name="assigned_vehicle">
                                        <option disabled selected>Select Vehicle</option>
                                        @foreach ($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}"
                                                {{ old('assigned_vehicle', $schedule->assigned_vehicle ?? '') == $vehicle->id ? 'selected' : '' }}>
                                                {{ $vehicle->vehicle_number }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('assigned_vehicle')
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
                                        <option value="Pending"
                                            {{ old('status', $schedule->status ?? '') == 'Pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="Picked"
                                            {{ old('status', $schedule->status ?? '') == 'Picked' ? 'selected' : '' }}>
                                            Picked</option>
                                        <option value="Transported"
                                            {{ old('status', $schedule->status ?? '') == 'Transported' ? 'selected' : '' }}>
                                            Transported</option>
                                        <option value="Treated"
                                            {{ old('status', $schedule->status ?? '') == 'Treated' ? 'selected' : '' }}>
                                            Treated</option>
                                        <option value="Disposed"
                                            {{ old('status', $schedule->status ?? '') == 'Disposed' ? 'selected' : '' }}>
                                            Disposed</option>
                                        <option value="Cancelled"
                                            {{ old('status', $schedule->status ?? '') == 'Cancelled' ? 'selected' : '' }}>
                                            Cancelled</option>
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
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function autocomplete(inp, arr) {
                /*the autocomplete function takes two arguments,
                the text field element and an array of possible autocompleted values:*/
                var currentFocus;
                /*execute a function when someone writes in the text field:*/
                inp.addEventListener("input", function(e) {
                    var a, b, i, val = this.value;
                    /*close any already open lists of autocompleted values*/
                    closeAllLists();
                    if (!val) {
                        return false;
                    }
                    currentFocus = -1;
                    /*create a DIV element that will contain the items (values):*/
                    a = document.createElement("DIV");
                    a.setAttribute("id", this.id + "autocomplete-list");
                    a.setAttribute("class", "autocomplete-items");
                    /*append the DIV element as a child of the autocomplete container:*/
                    this.parentNode.appendChild(a);
                    /*for each item in the array...*/
                    for (i = 0; i < arr.length; i++) {
                        /*check if the item starts with the same letters as the text field value:*/
                        if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
                            /*create a DIV element for each matching element:*/
                            b = document.createElement("DIV");
                            /*make the matching letters bold:*/
                            b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
                            b.innerHTML += arr[i].substr(val.length);
                            /*insert a input field that will hold the current array item's value:*/
                            b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
                            /*execute a function when someone clicks on the item value (DIV element):*/
                            b.addEventListener("click", function(e) {
                                /*insert the value for the autocomplete text field:*/
                                inp.value = this.getElementsByTagName("input")[0].value;
                                fetchCustomerName(inp.value);
                                /*close the list of autocompleted values,
                                (or any other open lists of autocompleted values:*/
                                closeAllLists();
                            });
                            a.appendChild(b);
                        }
                    }
                });

                /*execute a function presses a key on the keyboard:*/
                inp.addEventListener("keydown", function(e) {
                    var x = document.getElementById(this.id + "autocomplete-list");
                    if (x) x = x.getElementsByTagName("div");
                    if (e.keyCode == 40) {
                        /*If the arrow DOWN key is pressed,
                        increase the currentFocus variable:*/
                        currentFocus++;
                        /*and and make the current item more visible:*/
                        addActive(x);
                    } else if (e.keyCode == 38) { //up
                        /*If the arrow UP key is pressed,
                        decrease the currentFocus variable:*/
                        currentFocus--;
                        /*and and make the current item more visible:*/
                        addActive(x);
                    } else if (e.keyCode == 13) {
                        /*If the ENTER key is pressed, prevent the form from being submitted,*/
                        e.preventDefault();
                        if (currentFocus > -1) {
                            /*and simulate a click on the "active" item:*/
                            if (x) x[currentFocus].click();
                        }
                    }
                });

                function addActive(x) {
                    /*a function to classify an item as "active":*/
                    if (!x) return false;
                    /*start by removing the "active" class on all items:*/
                    removeActive(x);
                    if (currentFocus >= x.length) currentFocus = 0;
                    if (currentFocus < 0) currentFocus = (x.length - 1);
                    /*add class "autocomplete-active":*/
                    x[currentFocus].classList.add("autocomplete-active");
                }

                function removeActive(x) {
                    /*a function to remove the "active" class from all autocomplete items:*/
                    for (var i = 0; i < x.length; i++) {
                        x[i].classList.remove("autocomplete-active");
                    }
                }

                function closeAllLists(elmnt) {
                    /*close all autocomplete lists in the document,
                    except the one passed as an argument:*/
                    var x = document.getElementsByClassName("autocomplete-items");
                    for (var i = 0; i < x.length; i++) {
                        if (elmnt != x[i] && elmnt != inp) {
                            x[i].parentNode.removeChild(x[i]);
                        }
                    }
                }

                function fetchCustomerName(customer_id) {
                    var url = $("input[name='customer_url']").attr("url");
                    var formData = new FormData();
                    formData.append("customer_id", customer_id);

                    $.ajax({
                        url: url,
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            $('input[name="name"]').val("");
                            $('input[name="name"]').val(response.message.name);
                        },
                        error: function(error) {
                            alert(error.statusText + error.responseText);
                        },
                    });
                }

                /*execute a function when someone clicks in the document:*/
                document.addEventListener("click", function(e) {
                    closeAllLists(e.target);
                });
            }

            /*An array containing all the customer ids in the customer table:*/
            var customers = @json($customers);

            autocomplete(document.getElementById("customer_id"), customers);

        });
    </script>
@endsection
