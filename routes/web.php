<?php

use App\Http\Controllers\Labs\ApprovalDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/approval');
Route::get('/labs/approval', ApprovalDemoController::class)->name('labs.approval.index');
