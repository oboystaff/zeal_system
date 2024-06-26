<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Company;
use App\Http\Controllers\Site;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Driver;
use App\Http\Controllers\Vehicle;
use App\Http\Controllers\Transporter;
use App\Http\Controllers\WasteType;
use App\Http\Controllers\HazardClass;
use App\Http\Controllers\Schedule;
use App\Http\Controllers\Pickup;
use App\Http\Controllers\HandlingDisposition;
use App\Http\Controllers\WasteGenerator;
use App\Http\Controllers\WasteTransporter;
use App\Http\Controllers\LocationType;
use App\Http\Controllers\WasteReceiver;
use App\Http\Controllers\WasteDisposalTreatment;
use App\Http\Controllers\CompanyRep;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [Auth\LoginController::class, 'index']);

Route::group(['prefix' => 'user'], function () {

    Route::post('/create', [User\UserController::class, 'store']);

    Route::group(['middleware' => ['auth:sanctum']], function () {
        Route::get('/', [User\UserController::class, 'index']);
        Route::get('/show/{id}', [User\UserController::class, 'show']);
        Route::post('/update/{id}', [User\UserController::class, 'update']);
    });
});

Route::group(['prefix' => 'company', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Company\CompanyController::class, 'index']);
    Route::get('/show/{id}', [Company\CompanyController::class, 'show']);
    Route::post('/create', [Company\CompanyController::class, 'store']);
    Route::post('/update/{id}', [Company\CompanyController::class, 'update']);
});

Route::group(['prefix' => 'site', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Site\SiteController::class, 'index']);
    Route::get('/show/{id}', [Site\SiteController::class, 'show']);
    Route::get('/show-by-company/{id}', [Site\SiteController::class, 'showByCompany']);
    Route::post('/create', [Site\SiteController::class, 'store']);
    Route::post('/update/{id}', [Site\SiteController::class, 'update']);
});

Route::group(['prefix' => 'customer', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Customer\CustomerController::class, 'index']);
    Route::get('/show/{id}', [Customer\CustomerController::class, 'show']);
    Route::post('/create', [Customer\CustomerController::class, 'store']);
    Route::post('/update/{id}', [Customer\CustomerController::class, 'update']);
});

Route::group(['prefix' => 'driver', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Driver\DriverController::class, 'index']);
    Route::get('/show/{id}', [Driver\DriverController::class, 'show']);
    Route::post('/create', [Driver\DriverController::class, 'store']);
    Route::post('/update/{id}', [Driver\DriverController::class, 'update']);
});

Route::group(['prefix' => 'vehicle', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Vehicle\VehicleController::class, 'index']);
    Route::get('/show/{id}', [Vehicle\VehicleController::class, 'show']);
    Route::post('/create', [Vehicle\VehicleController::class, 'store']);
    Route::post('/update/{id}', [Vehicle\VehicleController::class, 'update']);
});

Route::group(['prefix' => 'transporter', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Transporter\TransporterController::class, 'index']);
    Route::get('/show/{id}', [Transporter\TransporterController::class, 'show']);
    Route::post('/create', [Transporter\TransporterController::class, 'store']);
    Route::post('/update/{id}', [Transporter\TransporterController::class, 'update']);
});

Route::group(['prefix' => 'waste-type', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [WasteType\WasteTypeController::class, 'index']);
    Route::get('/show/{id}', [WasteType\WasteTypeController::class, 'show']);
    Route::post('/create', [WasteType\WasteTypeController::class, 'store']);
    Route::post('/update/{id}', [WasteType\WasteTypeController::class, 'update']);
});

Route::group(['prefix' => 'hazard-class', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [HazardClass\HarzardClassController::class, 'index']);
    Route::get('/show/{id}', [HazardClass\HarzardClassController::class, 'show']);
    Route::post('/create', [HazardClass\HarzardClassController::class, 'store']);
    Route::post('/update/{id}', [HazardClass\HarzardClassController::class, 'update']);
});

Route::group(['prefix' => 'schedule', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Schedule\ScheduleController::class, 'index']);
    Route::get('/show/{id}', [Schedule\ScheduleController::class, 'show']);
    Route::post('/create', [Schedule\ScheduleController::class, 'store']);
    Route::post('/update/{id}', [Schedule\ScheduleController::class, 'update']);
});

Route::group(['prefix' => 'pickup', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [Pickup\PickupController::class, 'index']);
    Route::get('/show/{id}', [Pickup\PickupController::class, 'show']);
    Route::get('/details/{id}', [Pickup\PickupController::class, 'pickupDetails']);
    Route::post('/create', [Pickup\PickupController::class, 'store']);
    Route::post('/update/{id}', [Pickup\PickupController::class, 'update']);
});

Route::group(['prefix' => 'handling-disposition', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [HandlingDisposition\HandlingDispositionController::class, 'index']);
    Route::get('/show/{id}', [HandlingDisposition\HandlingDispositionController::class, 'show']);
    Route::post('/create', [HandlingDisposition\HandlingDispositionController::class, 'store']);
    Route::post('/update/{id}', [HandlingDisposition\HandlingDispositionController::class, 'update']);
});

Route::group(['prefix' => 'waste-generator', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [WasteGenerator\WasteGeneratorController::class, 'index']);
    Route::get('/show/{id}', [WasteGenerator\WasteGeneratorController::class, 'show']);
    Route::post('/create', [WasteGenerator\WasteGeneratorController::class, 'store']);
    Route::post('/update/{id}', [WasteGenerator\WasteGeneratorController::class, 'update']);
});

Route::group(['prefix' => 'waste-transporter', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [WasteTransporter\WasteTransporterController::class, 'index']);
    Route::get('/show/{id}', [WasteTransporter\WasteTransporterController::class, 'show']);
    Route::post('/create', [WasteTransporter\WasteTransporterController::class, 'store']);
    Route::post('/update/{id}', [WasteTransporter\WasteTransporterController::class, 'update']);
});

Route::group(['prefix' => 'location-type', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [LocationType\LocationTypeController::class, 'index']);
    Route::get('/show/{id}', [LocationType\LocationTypeController::class, 'show']);
    Route::post('/create', [LocationType\LocationTypeController::class, 'store']);
    Route::post('/update/{id}', [LocationType\LocationTypeController::class, 'update']);
});

Route::group(['prefix' => 'waste-receiver', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [WasteReceiver\WasteReceiverController::class, 'index']);
    Route::get('/show/{id}', [WasteReceiver\WasteReceiverController::class, 'show']);
    Route::post('/create', [WasteReceiver\WasteReceiverController::class, 'store']);
    Route::post('/update/{id}', [WasteReceiver\WasteReceiverController::class, 'update']);
});

Route::group(['prefix' => 'waste-dispose-treatment', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [WasteDisposalTreatment\WasteDisposalTreatmentController::class, 'index']);
    Route::get('/show/{id}', [WasteDisposalTreatment\WasteDisposalTreatmentController::class, 'show']);
    Route::post('/create', [WasteDisposalTreatment\WasteDisposalTreatmentController::class, 'store']);
    Route::post('/update/{id}', [WasteDisposalTreatment\WasteDisposalTreatmentController::class, 'update']);
});

Route::group(['prefix' => 'company-rep', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [CompanyRep\CompanyRepController::class, 'index']);
    Route::get('/show/{id}', [CompanyRep\CompanyRepController::class, 'show']);
    Route::post('/create', [CompanyRep\CompanyRepController::class, 'store']);
    Route::post('/update/{id}', [CompanyRep\CompanyRepController::class, 'update']);
});
