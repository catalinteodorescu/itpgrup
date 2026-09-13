<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InspectionController as AdminInspectionController;
use App\Http\Controllers\Admin\InspectorController as AdminInspectorController;
use App\Http\Controllers\Admin\InsurancePolicyController as AdminInsurancePolicyController;
use App\Http\Controllers\Admin\InsurerController as AdminInsurerController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Admin\VehicleTypeController as AdminVehicleTypeController;
use App\Http\Controllers\Public\BookingController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\InsuranceController;
use App\Http\Controllers\Public\LocationController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PollutionTaxController;
use App\Http\Controllers\Public\RcaCheckController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Site public
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/statii-itp', [LocationController::class, 'index'])->name('locations.index');
Route::get('/statii-itp/{location}', [LocationController::class, 'show'])->name('locations.show');

Route::get('/programare-itp', [BookingController::class, 'create'])->name('booking.create');
Route::get('/programare-itp/confirmare/{appointment}', [BookingController::class, 'confirmation'])->name('booking.confirmation');

Route::get('/verificare-rca', [RcaCheckController::class, 'index'])->name('rca.index');
Route::post('/verificare-rca', [RcaCheckController::class, 'check'])->name('rca.check');

Route::get('/calculeaza-taxa-poluare', [PollutionTaxController::class, 'index'])->name('pollution-tax.index');

Route::get('/asigurari-auto', [InsuranceController::class, 'index'])->name('insurance.index');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/legislatie', [PageController::class, 'legislation'])->name('pages.legislation');
Route::get('/parteneri', [PageController::class, 'partners'])->name('pages.partners');
Route::get('/acte-necesare-itp', [PageController::class, 'requiredDocuments'])->name('pages.required-documents');
Route::get('/verificare-itp', [PageController::class, 'itpVerification'])->name('pages.itp-verification');
Route::get('/vanzari-auto', [PageController::class, 'carSales'])->name('pages.car-sales');
Route::get('/politica-de-confidentialitate', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/politica-cookies', [PageController::class, 'cookies'])->name('pages.cookies');
Route::get('/termeni-si-conditii', [PageController::class, 'terms'])->name('pages.terms');

/*
|--------------------------------------------------------------------------
| Admin (/admin) - panou intern de administrare
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store']);
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('locations', AdminLocationController::class)->except('show');
        Route::resource('vehicle-types', AdminVehicleTypeController::class)->except('show')->parameters(['vehicle-types' => 'vehicleType']);
        Route::resource('inspectors', AdminInspectorController::class)->except('show');

        Route::resource('customers', AdminCustomerController::class)->only(['index', 'show', 'edit', 'update']);
        Route::resource('vehicles', AdminVehicleController::class)->only(['index', 'show', 'edit', 'update']);

        Route::resource('appointments', AdminAppointmentController::class)->except(['create', 'store']);
        Route::resource('inspections', AdminInspectionController::class)->except('show');
        Route::resource('insurers', AdminInsurerController::class)->except('show');
        Route::resource('insurance-policies', AdminInsurancePolicyController::class)->except('show')->parameters(['insurance-policies' => 'insurancePolicy']);

        Route::resource('announcements', AdminAnnouncementController::class)->except('show');
        Route::post('announcements/{announcement}/end-now', [AdminAnnouncementController::class, 'endNow'])->name('announcements.end-now');
    });
});
