<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KpiMarketingController;

Route::get('/', [KpiMarketingController::class, 'index'])->name('dashboard');
Route::post('/import', [KpiMarketingController::class, 'import'])->name('kpi.import');
Route::post('/reset', [KpiMarketingController::class, 'reset'])->name('kpi.reset');
