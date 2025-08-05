<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\InHouseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestReviewController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AvailabilityController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\HomeController;

// FRONTEND (TAMU) DOMAIN
Route::domain('eventease.amarishoteltasikmalaya.com')->group(function () {
    Route::get('/', function () {
        return view('landing');
    })->name('landing');

    Route::get('/events', [\App\Http\Controllers\BookingController::class, 'eventList'])->name('events.list');
    Route::get('/events/{event}', [\App\Http\Controllers\BookingController::class, 'show'])->name('events.show');
    Route::get('/booking', [\App\Http\Controllers\BookingController::class, 'showForm'])->name('booking.form');
    Route::post('/booking', [\App\Http\Controllers\BookingController::class, 'submit'])->name('booking.submit');
    Route::post('/booking/payment-proof', [\App\Http\Controllers\BookingController::class, 'uploadPaymentProof'])->name('booking.payment_proof');
    Route::post('/guest-review', [\App\Http\Controllers\GuestReviewController::class, 'store'])->name('guest-review.store');
    Route::get('/venue', [\App\Http\Controllers\BookingController::class, 'venue'])->name('venue');
    Route::get('/gallery', function () {
        $galleries = \App\Models\Gallery::latest()->get();
        return view('gallery', compact('galleries'));
    })->name('gallery');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

Route::get('/my-bookings', [\App\Http\Controllers\BookingController::class, 'myBookings'])->middleware('auth')->name('my-bookings');
Route::post('/api/available-rooms', [\App\Http\Controllers\BookingController::class, 'availableRooms'])->name('api.available-rooms');
Route::get('/test-send-email', [\App\Http\Controllers\SendEmailController::class, 'sendTestEmail']);

// Redirect root admin domain ke login (TANPA middleware auth/is_admin)
Route::domain('admin.eventease.amarishoteltasikmalaya.com')->get('/', function () {
    return redirect()->route('login');
});

// Universal home route for post-login redirect
Route::get('/home', [HomeController::class, 'index'])->name('home');

// BACKEND (ADMIN) DOMAIN
Route::domain('admin.eventease.amarishoteltasikmalaya.com')
    ->middleware(['auth', IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chartData');
        // Availability
        Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability');
        Route::post('/availability/check', [AvailabilityController::class, 'check'])->name('availability.check');
        // Reservations
        Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations');
        Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
        Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
        Route::get('/reservations/{id}', [ReservationController::class, 'show'])->name('reservations.show');
        Route::get('/reservations/{id}/edit', [ReservationController::class, 'edit'])->name('reservations.edit');
        Route::put('/reservations/{id}', [ReservationController::class, 'update'])->name('reservations.update');
        Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
        Route::post('/reservations/{id}/payment', [ReservationController::class, 'storePayment'])->name('reservations.storePayment');
        Route::get('/reservations/{id}/check-in', [ReservationController::class, 'checkIn'])->name('reservations.checkIn');
        Route::get('/reservations/{id}/check-out', [ReservationController::class, 'checkOut'])->name('reservations.checkOut');
        Route::delete('/reservations/delete-all', [ReservationController::class, 'deleteAll'])->name('reservations.deleteAll');
        Route::get('/reservations/{id}/export-pdf', [ReservationController::class, 'exportPdf'])->name('reservations.exportPdf');
        // Events
        Route::get('/events', [EventController::class, 'index'])->name('events');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::get('/events/{event}/toggle-status', [EventController::class, 'toggleStatus'])->name('events.toggleStatus');
        // Rooms
        Route::resource('rooms', \App\Http\Controllers\Admin\RoomController::class);
        Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
        Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
        Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
        Route::get('/rooms/{room}/toggle-availability', [RoomController::class, 'toggleAvailability'])->name('rooms.toggleAvailability');
        Route::get('/rooms/{room}/calendar', [RoomController::class, 'calendar'])->name('rooms.calendar');
        Route::resource('rooms.setups', \App\Http\Controllers\Admin\RoomSetupController::class);
        // In-House
        Route::get('/in-house', [InHouseController::class, 'index'])->name('in-house.index');
        Route::get('/in-house/{id}', [InHouseController::class, 'show'])->name('in-house.show');
        Route::get('/in-house/{id}/edit', [InHouseController::class, 'edit'])->name('in-house.edit');
        Route::put('/in-house/{id}', [InHouseController::class, 'update'])->name('in-house.update');
        Route::post('/in-house/{id}/payment', [InHouseController::class, 'addPayment'])->name('in-house.addPayment');
        Route::get('/in-house/{id}/check-out', [InHouseController::class, 'checkOut'])->name('in-house.checkOut');
        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/reservations-by-event', [ReportController::class, 'reservationsByEventType'])->name('reports.reservationsByEventType');
        Route::get('/reports/financial', [ReportController::class, 'financialReport'])->name('reports.financial');
        // Export Reports
        Route::get('/reports/reservations-by-event/excel', [ReportController::class, 'exportReservationsByEventTypeExcel'])->name('reports.exportReservationsByEventTypeExcel');
        Route::get('/reports/reservations-by-event/pdf', [ReportController::class, 'exportReservationsByEventTypePdf'])->name('reports.exportReservationsByEventTypePdf');
        Route::get('/reports/financial/excel', [ReportController::class, 'exportFinancialReportExcel'])->name('reports.exportFinancialReportExcel');
        Route::get('/reports/financial/pdf', [ReportController::class, 'exportFinancialReportPdf'])->name('reports.exportFinancialReportPdf');
        Route::get('/reports/reservations/excel', [ReportController::class, 'exportReservationsExcel'])->name('reports.exportReservationsExcel');
        // Payments
        Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class)->except(['show', 'destroy', 'create']);
        Route::post('/payments/{id}/void', [\App\Http\Controllers\Admin\PaymentController::class, 'void'])->name('payments.void');
        // Reviews
        Route::resource('reviews', \App\Http\Controllers\Admin\ReviewController::class)->only(['index', 'show', 'destroy']);
        // Gallery (admin)
        Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class)->names([
            'index' => 'gallery.index',
            'create' => 'gallery.create',
            'store' => 'gallery.store',
            'show' => 'gallery.show',
            'edit' => 'gallery.edit',
            'update' => 'gallery.update',
            'destroy' => 'gallery.destroy',
        ]);
    });

// Route AJAX untuk ambil gambar room
Route::get('/admin/rooms/{room}/images', [\App\Http\Controllers\Admin\RoomController::class, 'images'])->middleware('auth');
// Route AJAX untuk ambil data venue by id
Route::get('/admin/rooms/{room}/json', [\App\Http\Controllers\Admin\RoomController::class, 'json'])->middleware('auth');

require __DIR__ . '/auth.php';
