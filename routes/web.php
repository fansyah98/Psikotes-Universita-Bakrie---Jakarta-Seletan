<?php

use App\Http\Controllers\StudioController;
use App\Http\Controllers\FlimController;
use App\Http\Controllers\KursiController;
use App\Http\Controllers\BookingKursiController;
use App\Http\Controllers\JadwalController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::resource('/studio' , StudioController::class );
Route::resource('/flim',FlimController::class);
Route::resource('/kursi',KursiController::class);
Route::resource('/booking',BookingKursiController::class);
Route::resource('/jadwal',JadwalController::class);