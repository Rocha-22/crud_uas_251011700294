<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'home'])->name('home');
Route::get('/dataevent', [EventController::class, 'publicEvents'])->name('public.events');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [EventController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/events/export-pdf', [EventController::class, 'exportPdf'])->name('events.exportPdf');
    Route::resource('events', EventController::class)->except(['show']);
});

Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');