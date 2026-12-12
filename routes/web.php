<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// Contact form: at most 5 submissions per 10 minutes per visitor (IP address).
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,10')
    ->name('contact.send');