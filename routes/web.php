<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TrackingController;
use App\Http\Controllers\Admin\PaymentSubmissionController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\ShipmentHistoryController;
use App\Http\Controllers\Admin\HoldController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('tracking.search');
});
Route::get('/track', [TrackingController::class, 'search'])
    ->name('tracking.search');
Route::post('/track', [TrackingController::class, 'result'])
    ->name('tracking.result');
Route::post(
    '/track/payment-submit/{shipment}',
    [PaymentSubmissionController::class, 'store']
)->name('payment.submit');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'loginForm'])
        ->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('admin.login.submit');
});
Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Shipments
    |--------------------------------------------------------------------------
    */

    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])
        ->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->name('shipments.store');
    Route::get(
    '/settings',
    [SettingController::class, 'edit']
    )->name('settings.edit');
    Route::post(
    '/settings',
    [SettingController::class, 'update']
    )->name('settings.update');
    Route::get('/admins', [UserController::class, 'index'])
    ->name('admins.index');
    Route::get('/admins/create', [UserController::class, 'create'])
    ->name('admins.create');
    Route::post('/admins', [UserController::class, 'store'])
    ->name('admins.store');
     Route::delete('/admins/{user}', [UserController::class, 'destroy'])
    ->name('admins.destroy');
    
    /*
    |--------------------------------------------------------------------------
    | Shipment Histories
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/shipments/{shipment}/histories',
        [ShipmentHistoryController::class, 'index']
    )->name('histories.index');
    Route::post(
        '/shipments/{shipment}/histories',
        [ShipmentHistoryController::class, 'store']
    )->name('histories.store');

    /*
    |--------------------------------------------------------------------------
    | Holds
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/shipments/{shipment}/hold',
        [HoldController::class, 'create']
    )->name('holds.create');
    Route::post(
        '/shipments/{shipment}/hold',
        [HoldController::class, 'store']
    )->name('holds.store');

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/payment-gateways',
        [PaymentGatewayController::class, 'index']
    )->name('gateways.index');
    Route::get(
        '/payment-gateways/create',
        [PaymentGatewayController::class, 'create']
    )->name('gateways.create');
    Route::post(
        '/payment-gateways',
        [PaymentGatewayController::class, 'store']
    )->name('gateways.store');

    /*
    |--------------------------------------------------------------------------
    | Payment Submissions
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/payment-submissions',
        [PaymentSubmissionController::class, 'index']
    )->name('submissions.index');
    Route::post(
        '/payment-submissions/{submission}/approve',
        [PaymentSubmissionController::class, 'approve']
    )->name('submissions.approve');
    Route::post(
        '/payment-submissions/{submission}/reject',
        [PaymentSubmissionController::class, 'reject']
    )->name('submissions.reject');
});