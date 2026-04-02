<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;

/*
|--------------------------------------------------------------------------
| Web Routes — PT Yavasta Tiga Harmoni
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Static Pages
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

// Fleet
Route::get('/fleet', [ServiceController::class, 'fleet'])->name('fleet');

// Executive Services (dropdown sub-pages)
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/car-rental', [ServiceController::class, 'carRental'])->name('car-rental');
    Route::get('/family-travel', [ServiceController::class, 'familyTravel'])->name('family-travel');
    Route::get('/vvip', [ServiceController::class, 'vvip'])->name('vvip');
    Route::get('/cargo', [ServiceController::class, 'cargo'])->name('cargo');
});

// Booking
Route::get('/booking', [BookingController::class, 'index'])->name('booking');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Check Booking
Route::get('/check-booking', [BookingController::class, 'checkForm'])->name('check-booking');
Route::post('/check-booking', [BookingController::class, 'checkSubmit'])->name('check-booking.submit');

// Cargo Quote
Route::get('/quote', [BookingController::class, 'quoteForm'])->name('quote');
Route::post('/quote', [BookingController::class, 'quote'])->name('quote.store');
