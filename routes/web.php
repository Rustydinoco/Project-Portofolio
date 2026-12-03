<?php

use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\RadarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::post('/locale/{locale}', [PortfolioController::class, 'switchLocale'])->name('locale.switch');
Route::get('/cv/download', [PortfolioController::class, 'downloadCv'])->name('cv.download');
Route::get('/portfolio/print', [PortfolioController::class, 'printPortfolio'])->name('portfolio.print');

Route::get('/api/status', StatusController::class)->name('api.status');

Route::post('/api/lab/shorten', [LabController::class, 'shorten'])
    ->middleware('throttle:15,1')
    ->name('api.lab.shorten');
Route::get('/api/lab/stats', [LabController::class, 'stats'])->name('api.lab.stats');
Route::get('/s/{code}', [LabController::class, 'redirect'])->name('lab.redirect');

Route::get('/radar/{slug}', [RadarController::class, 'show'])->name('radar.show');
Route::post('/api/radar/{slug}/react', [RadarController::class, 'react'])
    ->middleware('throttle:20,1')
    ->name('api.radar.react');
