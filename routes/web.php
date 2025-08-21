<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlController;

Route::get('/', [UrlController::class, 'index'])->name('home');

// URL Shorten Form Submission
Route::post('/shorten', [UrlController::class, 'store'])->name('shorten');

// Redirect Short URLs
Route::get('/{code}', [UrlController::class, 'redirect'])->name('redirect');

// Delete URL
Route::delete('/urls/{id}', [UrlController::class, 'destroy'])->name('urls.destroy');
