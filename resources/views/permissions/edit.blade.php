@extends('layouts.base')

@section('page-styles')
@endsection

@section('page-content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">Permissions Management</h4>
                        <span>Assign Permission to Role</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('permissions.index') }}" class="btn btn-primary mb-2 me-4">Back</a>
                    </div>


                    <form class="row g-3 needs-validation" method="POST"
                        action="{{ route('permissions.update', $role->id) }}">
                        @csrf

                        <div class="col-md-12">
                            <label for="exampleFormControlInput1">Role Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="exampleFormControlInput1" name="name" value="{{ $role->name }}" readonly>
                        </div>

                        <label for="permissions" class="form-label" style="margin-top:50px">Assign Permissions</label>
                        <hr />

                        <!-- dashboard -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.dashboards')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('dashboards.operational')" @if (in_array('dashboards.operational', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.dashboards.operational')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- users -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.users')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('users.view')" @if (in_array('users.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.users.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('users.create')" @if (in_array('users.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.users.create')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('users.update')" @if (in_array('users.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.users.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- roles-->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.user_roles')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('roles.view')" @if (in_array('roles.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.roles.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('roles.create')" @if (in_array('roles.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.roles.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('roles.update')" @if (in_array('roles.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.roles.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- permissions -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.permissions')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('permissions.view')" @if (in_array('permissions.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.permissions.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('permissions.create')" @if (in_array('permissions.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.permissions.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('permissions.update')" @if (in_array('permissions.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.permissions.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- companies -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.companies')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('companies.view')" @if (in_array('companies.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.companies.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('companies.create')" @if (in_array('companies.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.companies.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('companies.update')" @if (in_array('companies.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.companies.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- sites -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.sites')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('sites.view')" @if (in_array('sites.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.sites.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('sites.create')" @if (in_array('sites.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.sites.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('sites.update')" @if (in_array('sites.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.sites.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- customers -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.customers')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('customers.view')" @if (in_array('customers.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.customers.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('customers.create')" @if (in_array('customers.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.customers.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('customers.update')" @if (in_array('customers.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.customers.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- drivers -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.drivers')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('drivers.view')" @if (in_array('drivers.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.drivers.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('drivers.create')" @if (in_array('drivers.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.drivers.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('drivers.update')" @if (in_array('drivers.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.drivers.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- vehicles -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.vehicles')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('vehicles.view')" @if (in_array('vehicles.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.vehicles.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('vehicles.create')" @if (in_array('vehicles.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.vehicles.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('vehicles.update')" @if (in_array('vehicles.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.vehicles.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- transporters -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.transporters')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('transporters.view')" @if (in_array('transporters.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.transporters.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('transporters.create')" @if (in_array('transporters.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.transporters.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('transporters.update')" @if (in_array('transporters.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.transporters.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- waste type -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.waste-types')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('waste-types.view')" @if (in_array('waste-types.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.waste-types.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('waste-types.create')" @if (in_array('waste-types.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.waste-types.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('waste-types.update')" @if (in_array('waste-types.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.waste-types.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- hazard classes -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.hazard-classes')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('hazard-classes.view')" @if (in_array('hazard-classes.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.hazard-classes.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('hazard-classes.create')" @if (in_array('hazard-classes.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.hazard-classes.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('hazard-classes.update')" @if (in_array('hazard-classes.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.hazard-classes.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- handling disposition -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.handling-dispositions')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('handling-dispositions.view')" @if (in_array('handling-dispositions.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.handling-dispositions.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('handling-dispositions.create')" @if (in_array('handling-dispositions.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.handling-dispositions.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('handling-dispositions.update')" @if (in_array('handling-dispositions.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.handling-dispositions.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- location types -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.location-types')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('location-types.view')" @if (in_array('location-types.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.location-types.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('location-types.create')" @if (in_array('location-types.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.location-types.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('location-types.update')" @if (in_array('location-types.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.location-types.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- schedules -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.schedules')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('schedules.view')" @if (in_array('schedules.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.schedules.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('schedules.create')" @if (in_array('schedules.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.schedules.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('schedules.update')" @if (in_array('schedules.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.schedules.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>

                        <!-- pickups -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.pickups')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('pickups.view')" @if (in_array('pickups.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.pickups.view')
                                    </label>
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('pickups.create')" @if (in_array('pickups.create', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.pickups.create')
                                    </label>
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('pickups.update')" @if (in_array('pickups.update', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.pickups.update')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>


                        <!-- reports -->
                        <div class="check_group">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <h5>@lang('role.reports')</h5>
                                </div>

                                <div class="col-md-2 text-center">
                                    <label class="d-block" for="chk-ani">
                                        <input class="form-check-input check_all" id="chk-ani " type="checkbox">
                                        @lang('role.select_all')
                                    </label>

                                </div>
                                <div class="col-md-7 col-md-offset-1">
                                    <label for="chk-ani">
                                        <input class="form-check-input" name="permissions[]" id="chk-ani"
                                            value="@lang('reports.view')" @if (in_array('reports.view', $role_permissions)) checked @endif
                                            type="checkbox">
                                        @lang('role.reports.view')
                                    </label>
                                </div>
                            </div>
                            <hr />
                        </div>


                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Update Permission</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script src="{{ asset('assets/js/permission/role.js') }}"></script>
@endsection
