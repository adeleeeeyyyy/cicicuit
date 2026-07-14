<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DatabaseComparisonController;

Route::get('/', function () {
    return view('dashboard');
});

// Comparison Benchmarks & Playgrounds API Routes
Route::prefix('api/db-comparison')->group(function () {
    Route::get('/stats', [DatabaseComparisonController::class, 'getStats']);
    Route::post('/seed', [DatabaseComparisonController::class, 'seedData']);
    Route::get('/benchmark/read', [DatabaseComparisonController::class, 'runReadBenchmark']);
    Route::get('/benchmark/aggregate', [DatabaseComparisonController::class, 'runAggregationBenchmark']);
    Route::post('/exclusive/postgres-transaction', [DatabaseComparisonController::class, 'demonstrateTransaction']);
    Route::post('/exclusive/mongo-flexibility', [DatabaseComparisonController::class, 'demonstrateMongoFlexibility']);
});
