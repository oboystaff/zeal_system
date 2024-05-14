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
