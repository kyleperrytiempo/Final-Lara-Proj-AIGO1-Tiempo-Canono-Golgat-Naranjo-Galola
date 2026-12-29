<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EvaluationController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('events', EventController::class);
    Route::resource('attendances', AttendanceController::class)->except('destroy');
    Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])
        ->middleware('admin')->name('attendances.destroy');
    Route::get('/evaluations/event/{event}', [EvaluationController::class, 'eventFeedback'])
        ->name('evaluations.event');
    Route::resource('evaluations', EvaluationController::class);
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('members', MemberController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

});

require __DIR__.'/auth.php';