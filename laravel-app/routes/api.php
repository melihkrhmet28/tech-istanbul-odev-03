<?php

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/status', [PortalController::class, 'apiStatus'])->name('api.status');
Route::get('/services', [PortalController::class, 'apiServices'])->name('api.services');
Route::get('/compare', [PortalController::class, 'apiCompare'])->name('api.compare');
Route::get('/health', fn () => response()->json([
    'ok' => true,
    'runtime' => 'Laravel ' . app()->version() . ' / PHP ' . PHP_VERSION,
    'timestamp_utc' => now()->utc()->toIso8601String(),
]));
