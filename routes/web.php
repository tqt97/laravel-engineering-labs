<?php

use App\Http\Controllers\Labs\FailureLabController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('labs.failure.index'));

Route::prefix('labs/failure')->name('labs.failure.')->group(function (): void {
    Route::get('/', [FailureLabController::class, 'index'])->name('index');
    Route::post('/concurrency/reset', [FailureLabController::class, 'concurrencyReset'])->name('concurrency.reset');
    Route::post('/concurrency/run', [FailureLabController::class, 'concurrencyRun'])->name('concurrency.run');
    Route::post('/retry/run', [FailureLabController::class, 'retryRun'])->name('retry.run');
    Route::post('/idempotency/reset', [FailureLabController::class, 'idempotencyReset'])->name('idempotency.reset');
    Route::post('/idempotency/run', [FailureLabController::class, 'idempotencyRun'])->name('idempotency.run');
    Route::post('/circuit/reset', [FailureLabController::class, 'circuitReset'])->name('circuit.reset');
    Route::post('/circuit/run', [FailureLabController::class, 'circuitRun'])->name('circuit.run');
});
