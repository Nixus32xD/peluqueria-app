<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\BarberController as AdminBarberController;
use App\Http\Controllers\Admin\BusinessDayExceptionController;
use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\Admin\BusinessSettingsController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Appointments\AppointmentController;
use App\Http\Controllers\Barber\AvailabilityController as BarberAvailabilityController;
use App\Http\Controllers\Barber\DashboardController as BarberDashboardController;
use App\Http\Controllers\Booking\AvailabilityController;
use App\Http\Controllers\Booking\BookingController;
use App\Http\Controllers\Customer\AppointmentController as CustomerAppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/reservar', BookingController::class)->name('booking.index');
    Route::get('/availability/slots', AvailabilityController::class)->name('booking.availability');

    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/assign', [AppointmentController::class, 'assignPending'])->name('appointments.assign');
    Route::patch('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');

    Route::prefix('/me')->name('customer.')->group(function () {
        Route::get('/appointments', [CustomerAppointmentController::class, 'index'])->name('appointments.index');
    });

    Route::middleware('can:access-barber')
        ->prefix('/barber')
        ->name('barber.')
        ->group(function () {
            Route::get('/', BarberDashboardController::class)->name('dashboard');
            Route::get('/availability', [BarberAvailabilityController::class, 'edit'])->name('availability.edit');
            Route::put('/availability', [BarberAvailabilityController::class, 'update'])->name('availability.update');
        });

    Route::middleware('can:access-admin')
        ->prefix('/admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', AdminDashboardController::class)->name('dashboard');
            Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
            Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
            Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
            Route::put('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
            Route::get('/promotions', [AdminPromotionController::class, 'index'])->name('promotions.index');
            Route::post('/promotions', [AdminPromotionController::class, 'store'])->name('promotions.store');
            Route::put('/promotions/{promotion}', [AdminPromotionController::class, 'update'])->name('promotions.update');
            Route::get('/barbers', [AdminBarberController::class, 'index'])->name('barbers.index');
            Route::post('/barbers', [AdminBarberController::class, 'store'])->name('barbers.store');
            Route::put('/barbers/{barber}', [AdminBarberController::class, 'update'])->name('barbers.update');
            Route::get('/site', [BusinessSettingsController::class, 'edit'])->name('site.edit');
            Route::put('/site', [BusinessSettingsController::class, 'update'])->name('site.update');
            Route::put('/business-hours', [BusinessHourController::class, 'update'])->name('business-hours.update');
            Route::put('/day-exceptions', [BusinessDayExceptionController::class, 'update'])->name('day-exceptions.update');
        });
});

require __DIR__.'/auth.php';
