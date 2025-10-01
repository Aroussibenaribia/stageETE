<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\ClientDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Appointment routes - require authentication
Route::middleware('auth')->group(function () {
    Route::get('/rendez-vous', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/rendez-vous/{availability}/creer', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/rendez-vous', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/rendez-vous/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    
    // Payment routes
    Route::post('/paiement/{appointment}/process', [\App\Http\Controllers\PaymentController::class, 'process'])
        ->name('payment.process');
    Route::get('/paiement/{appointment}/success', [\App\Http\Controllers\PaymentController::class, 'success'])
        ->name('payment.success');
});

require __DIR__.'/auth.php';

// Lawyer Dashboard Routes
Route::middleware(['auth', 'role:avocat'])->prefix('avocat')->name('lawyer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\LawyerDashboardController::class, 'index'])->name('dashboard');
    Route::put('/price', [\App\Http\Controllers\LawyerDashboardController::class, 'updatePrice'])->name('price.update');
    Route::get('/availabilities/create', [\App\Http\Controllers\LawyerAvailabilityController::class, 'create'])->name('availabilities.create');
    Route::post('/availabilities', [\App\Http\Controllers\LawyerAvailabilityController::class, 'store'])->name('availabilities.store');
    Route::get('/availabilities/slots', [\App\Http\Controllers\LawyerAvailabilityController::class, 'showAvailableSlots'])->name('availabilities.slots');
    Route::get('/unavailabilities/create', [\App\Http\Controllers\LawyerAvailabilityController::class, 'createUnavailability'])->name('unavailabilities.create');
    Route::post('/unavailabilities', [\App\Http\Controllers\LawyerAvailabilityController::class, 'storeUnavailability'])->name('unavailabilities.store');
});
