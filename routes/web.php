<?php

use App\Http\Controllers\Labs\FailureLabController;
use App\Http\Controllers\Labs\IntermediateLabController;
use App\Http\Controllers\Labs\LabPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LabPortalController::class, 'index'])->name('labs.portal');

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

Route::prefix('labs/intermediate')->name('labs.intermediate.')->group(function (): void {
    Route::get('/{lab}', [IntermediateLabController::class, 'show'])->name('show');
    Route::post('/{lab}/run', [IntermediateLabController::class, 'run'])->name('run');
    Route::post('/{lab}/reset', [IntermediateLabController::class, 'reset'])->name('reset');
});

Route::get('/labs/notification-preference', \App\Http\Controllers\Labs\NotificationPreferenceBranchDemoController::class)->name('labs.notification-preference.index');
