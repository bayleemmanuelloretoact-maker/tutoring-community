<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TutoringSessionController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('register');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('tutoring-sessions', TutoringSessionController::class);
    Route::post('tutoring-sessions/{tutoring_session}/join', [BookingController::class, 'store'])->name('tutoring-sessions.join');
    Route::delete('tutoring-sessions/{tutoring_session}/leave', [BookingController::class, 'destroy'])->name('tutoring-sessions.leave');
});

require __DIR__.'/auth.php';
