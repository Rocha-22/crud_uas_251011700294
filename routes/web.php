<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PemainOlahragaController;
use App\Models\PemainOlahraga;
use Illuminate\Support\Facades\Route;

// Halaman depan publik (tanpa login)
Route::get('/', function () {
    $items = PemainOlahraga::latest()->get();
    return view('welcome', compact('items'));
})->name('home');

// Login & Logout manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.process')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman CRUD Backend (wajib login)
Route::middleware('auth')->group(function () {
    Route::resource('pemain-olahraga', PemainOlahragaController::class);
});