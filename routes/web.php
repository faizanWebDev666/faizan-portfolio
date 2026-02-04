<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portfolio');
});

Route::post('/contact', [App\Http\Controllers\ContactController::class, 'submit'])->name('contact.submit');
