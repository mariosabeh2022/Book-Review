<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.index');
});


Route::resource('books', BookController::class)->only(['index', 'show']);


// Review routes (nested)
Route::get('books/{book}/reviews/create', [ReviewController::class, 'create'])
    ->name('books.reviews.create');

// Apply throttle middleware only on POST
Route::post('books/{book}/reviews', [ReviewController::class, 'store'])
    ->middleware('throttle:5,1') // max 5 reviews per minute per IP/user
    ->name('books.reviews.store');
