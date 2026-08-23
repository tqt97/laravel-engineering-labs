<?php

use App\Http\Controllers\Labs\ReportExportDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/report-export');
Route::get('/labs/report-export', ReportExportDemoController::class)->name('labs.report-export.index');
