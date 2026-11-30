<?php

use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\LabController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/status', StatusController::class)->name('api.status');

Route::post('/api/lab/shorten', [LabController::class, 'shorten'])
    ->middleware('throttle:15,1')
    ->name('api.lab.shorten');
Route::get('/api/lab/stats', [LabController::class, 'stats'])->name('api.lab.stats');
Route::get('/s/{code}', [LabController::class, 'redirect'])->name('lab.redirect');
