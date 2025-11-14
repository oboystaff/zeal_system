<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth;
use App\Http\Controllers\Web\Dashboard;
use App\Http\Controllers\Web\User;
use App\Http\Controllers\Web\Customer;
use App\Http\Controllers\Web\Company;
use App\Http\Controllers\Web\Site;
use App\Http\Controllers\Web\Driver;
use App\Http\Controllers\Web\Vehicle;
use App\Http\Controllers\Web\Transporter;
use App\Http\Controllers\Web\WasteType;
use App\Http\Controllers\Web\HazardClass;
use App\Http\Controllers\Web\HandlingDisposition;
use App\Http\Controllers\Web\LocationType;
use App\Http\Controllers\Web\Schedule;
use App\Http\Controllers\Web\Pickup;
use App\Http\Controllers\Web\Report;
use App\Http\Controllers\Web\Role;
use App\Http\Controllers\Web\Permission;
use App\Http\Controllers\Web\Certificate;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [Auth\LoginController::class, 'index'])->name('auth.index');
Route::post('/login', [Auth\LoginController::class, 'login'])->name('auth.login');
Route::get('/logout', [Auth\LoginController::class, 'logout'])->name('auth.logout');

Route::group(['prefix' => 'dashboard', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/operational', [Dashboard\DashboardController::class, 'operational'])->name('dashboard.operational');
    Route::get('/summary', [Dashboard\DashboardController::class, 'summary'])->name('dashboard.summary');
});

Route::group(['prefix' => 'user', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [User\UserController::class, 'index'])->name('users.index');
    Route::get('/create', [User\UserController::class, 'create'])->name('users.create');
    Route::get('/show/{user}', [User\UserController::class, 'show'])->name('users.show');
    Route::get('/edit/{user}', [User\UserController::class, 'edit'])->name('users.edit');
    Route::post('/create', [User\UserController::class, 'store'])->name('users.store');
    Route::post('/update/{user}', [User\UserController::class, 'update'])->name('users.update');
});

Route::group(['prefix' => 'customer', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Customer\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/create', [Customer\CustomerController::class, 'create'])->name('customers.create');
    Route::get('/show/{customer}', [Customer\CustomerController::class, 'show'])->name('customers.show');
    Route::get('/edit/{customer}', [Customer\CustomerController::class, 'edit'])->name('customers.edit');
    Route::get('/statement/{customer}', [Customer\CustomerController::class, 'statement'])->name('customers.statement');
    Route::post('/create', [Customer\CustomerController::class, 'store'])->name('customers.store');
    Route::post('/update/{customer}', [Customer\CustomerController::class, 'update'])->name('customers.update');
});

Route::group(['prefix' => 'company', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Company\CompanyController::class, 'index'])->name('companies.index');
    Route::get('/create', [Company\CompanyController::class, 'create'])->name('companies.create');
    Route::get('/show/{company}', [Company\CompanyController::class, 'show'])->name('companies.show');
    Route::get('/edit/{company}', [Company\CompanyController::class, 'edit'])->name('companies.edit');
    Route::post('/create', [Company\CompanyController::class, 'store'])->name('companies.store');
    Route::post('/update/{company}', [Company\CompanyController::class, 'update'])->name('companies.update');
});

Route::group(['prefix' => 'site', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Site\SiteController::class, 'index'])->name('sites.index');
    Route::get('/create', [Site\SiteController::class, 'create'])->name('sites.create');
    Route::get('/show/{site}', [Site\SiteController::class, 'show'])->name('sites.show');
    Route::get('/edit/{site}', [Site\SiteController::class, 'edit'])->name('sites.edit');
    Route::post('/create', [Site\SiteController::class, 'store'])->name('sites.store');
    Route::post('/update/{site}', [Site\SiteController::class, 'update'])->name('sites.update');
});

Route::group(['prefix' => 'driver', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Driver\DriverController::class, 'index'])->name('drivers.index');
    Route::get('/create', [Driver\DriverController::class, 'create'])->name('drivers.create');
    Route::get('/show/{driver}', [Driver\DriverController::class, 'show'])->name('drivers.show');
    Route::get('/edit/{driver}', [Driver\DriverController::class, 'edit'])->name('drivers.edit');
    Route::post('/create', [Driver\DriverController::class, 'store'])->name('drivers.store');
    Route::post('/update/{driver}', [Driver\DriverController::class, 'update'])->name('drivers.update');
});

Route::group(['prefix' => 'vehicle', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Vehicle\VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/create', [Vehicle\VehicleController::class, 'create'])->name('vehicles.create');
    Route::get('/show/{vehicle}', [Vehicle\VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/edit/{vehicle}', [Vehicle\VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::post('/create', [Vehicle\VehicleController::class, 'store'])->name('vehicles.store');
    Route::post('/update/{vehicle}', [Vehicle\VehicleController::class, 'update'])->name('vehicles.update');
});

Route::group(['prefix' => 'transporter', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Transporter\TransporterController::class, 'index'])->name('transporters.index');
    Route::get('/create', [Transporter\TransporterController::class, 'create'])->name('transporters.create');
    Route::get('/show/{transporter}', [Transporter\TransporterController::class, 'show'])->name('transporters.show');
    Route::get('/edit/{transporter}', [Transporter\TransporterController::class, 'edit'])->name('transporters.edit');
    Route::post('/create', [Transporter\TransporterController::class, 'store'])->name('transporters.store');
    Route::post('/update/{transporter}', [Transporter\TransporterController::class, 'update'])->name('transporters.update');
});

Route::group(['prefix' => 'waste-type', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [WasteType\WasteTypeController::class, 'index'])->name('waste-types.index');
    Route::get('/create', [WasteType\WasteTypeController::class, 'create'])->name('waste-types.create');
    Route::get('/show/{wasteType}', [WasteType\WasteTypeController::class, 'show'])->name('waste-types.show');
    Route::get('/edit/{wasteType}', [WasteType\WasteTypeController::class, 'edit'])->name('waste-types.edit');
    Route::post('/create', [WasteType\WasteTypeController::class, 'store'])->name('waste-types.store');
    Route::post('/update/{wasteType}', [WasteType\WasteTypeController::class, 'update'])->name('waste-types.update');
});

Route::group(['prefix' => 'hazard-class', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [HazardClass\HazardClassController::class, 'index'])->name('hazard-classes.index');
    Route::get('/create', [HazardClass\HazardClassController::class, 'create'])->name('hazard-classes.create');
    Route::get('/show/{hazardClass}', [HazardClass\HazardClassController::class, 'show'])->name('hazard-classes.show');
    Route::get('/edit/{hazardClass}', [HazardClass\HazardClassController::class, 'edit'])->name('hazard-classes.edit');
    Route::post('/create', [HazardClass\HazardClassController::class, 'store'])->name('hazard-classes.store');
    Route::post('/update/{hazardClass}', [HazardClass\HazardClassController::class, 'update'])->name('hazard-classes.update');
});

Route::group(['prefix' => 'handling-disposition', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [HandlingDisposition\HandlingDispositionController::class, 'index'])->name('handling-dispositions.index');
    Route::get('/create', [HandlingDisposition\HandlingDispositionController::class, 'create'])->name('handling-dispositions.create');
    Route::get('/show/{handlingDisposition}', [HandlingDisposition\HandlingDispositionController::class, 'show'])->name('handling-dispositions.show');
    Route::get('/edit/{handlingDisposition}', [HandlingDisposition\HandlingDispositionController::class, 'edit'])->name('handling-dispositions.edit');
    Route::post('/create', [HandlingDisposition\HandlingDispositionController::class, 'store'])->name('handling-dispositions.store');
    Route::post('/update/{handlingDisposition}', [HandlingDisposition\HandlingDispositionController::class, 'update'])->name('handling-dispositions.update');
});

Route::group(['prefix' => 'location-type', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [LocationType\LocationTypeController::class, 'index'])->name('location-types.index');
    Route::get('/create', [LocationType\LocationTypeController::class, 'create'])->name('location-types.create');
    Route::get('/show/{locationType}', [LocationType\LocationTypeController::class, 'show'])->name('location-types.show');
    Route::get('/edit/{locationType}', [LocationType\LocationTypeController::class, 'edit'])->name('location-types.edit');
    Route::post('/create', [LocationType\LocationTypeController::class, 'store'])->name('location-types.store');
    Route::post('/update/{locationType}', [LocationType\LocationTypeController::class, 'update'])->name('location-types.update');
});

Route::group(['prefix' => 'schedule', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Schedule\ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/create', [Schedule\ScheduleController::class, 'create'])->name('schedules.create');
    Route::get('/show/{schedule}', [Schedule\ScheduleController::class, 'show'])->name('schedules.show');
    Route::get('/edit/{schedule}', [Schedule\ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::post('/create', [Schedule\ScheduleController::class, 'store'])->name('schedules.store');
    Route::post('/update/{schedule}', [Schedule\ScheduleController::class, 'update'])->name('schedules.update');
    Route::post('/fetch-customer', [Schedule\ScheduleController::class, 'fetchCustomer'])->name('ajax.customer');
});

Route::group(['prefix' => 'pickup', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Pickup\PickupController::class, 'index'])->name('pickups.index');
    Route::get('/create', [Pickup\PickupController::class, 'create'])->name('pickups.create');
    Route::get('/show/{pickup}', [Pickup\PickupController::class, 'show'])->name('pickups.show');
    Route::get('/edit/{pickup}', [Pickup\PickupController::class, 'edit'])->name('pickups.edit');
    Route::post('/create', [Pickup\PickupController::class, 'store'])->name('pickups.store');
    Route::post('/update/{pickup}', [Pickup\PickupController::class, 'update'])->name('pickups.update');
    Route::get('/print/manifest/{pickup}', [Pickup\PickupController::class, 'printManifest'])->name('pickups.print-manifest');
});

Route::group(['prefix' => 'report', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/customer-report', [Report\CustomerReportController::class, 'index'])->name('customer-reports.index');
    Route::get('/vehicle-report', [Report\VehicleReportController::class, 'index'])->name('vehicle-reports.index');
    Route::get('/driver-report', [Report\DriverReportController::class, 'index'])->name('driver-reports.index');
    Route::get('/transporter-report', [Report\TransporterReportController::class, 'index'])->name('transporter-reports.index');
    Route::get('/schedule-report', [Report\ScheduleReportController::class, 'index'])->name('schedule-reports.index');
    Route::get('/pickup-report', [Report\PickupReportController::class, 'index'])->name('pickup-reports.index');
    Route::get('/waste-management-report', [Report\WasteManagementReportController::class, 'index'])->name('waste-management-reports.index');
    Route::get('/waste-tracking-report', [Report\WasteTrackingLogReportController::class, 'index'])->name('waste-tracking-reports.index');
    Route::post('/customer-graph', [Report\CustomerReportController::class, 'graph'])->name('customer-reports.graph');
    Route::post('/vehicle-graph', [Report\VehicleReportController::class, 'graph'])->name('vehicle-reports.graph');
    Route::post('/driver-graph', [Report\DriverReportController::class, 'graph'])->name('driver-reports.graph');
    Route::post('/transporter-graph', [Report\TransporterReportController::class, 'graph'])->name('transporter-reports.graph');
    Route::post('/schedule-graph', [Report\ScheduleReportController::class, 'graph'])->name('schedule-reports.graph');
    Route::post('/pickup-graph', [Report\PickupReportController::class, 'graph'])->name('pickup-reports.graph');
    Route::post('/waste-management-graph', [Report\WasteManagementReportController::class, 'graph'])->name('waste-management-reports.graph');
});

Route::group(['prefix' => 'role', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Role\RoleController::class, 'index'])->name('roles.index');
    Route::get('/create', [Role\RoleController::class, 'create'])->name('roles.create');
    Route::get('/show/{role}', [Role\RoleController::class, 'show'])->name('roles.show');
    Route::get('/edit/{role}', [Role\RoleController::class, 'edit'])->name('roles.edit');
    Route::post('/create', [Role\RoleController::class, 'store'])->name('roles.store');
    Route::post('/update/{role}', [Role\RoleController::class, 'update'])->name('roles.update');
});

Route::group(['prefix' => 'permission', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Permission\PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/create', [Permission\PermissionController::class, 'create'])->name('permissions.create');
    Route::get('/show/{permission}', [Permission\PermissionController::class, 'show'])->name('permissions.show');
    Route::get('/edit/{permission}', [Permission\PermissionController::class, 'edit'])->name('permissions.edit');
    Route::post('/create', [Permission\PermissionController::class, 'store'])->name('permissions.store');
    Route::post('/update/{permission}', [Permission\PermissionController::class, 'update'])->name('permissions.update');
});

Route::group(['prefix' => 'certificate', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Certificate\CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/data', [Certificate\CertificateController::class, 'getCertificates'])->name('certificates.data');
    Route::get('/print', [Certificate\CertificateController::class, 'print'])->name('certificates.print');
    Route::post('/ajax', [Certificate\CertificateController::class, 'getSite'])->name('certificates.site_url');
});
