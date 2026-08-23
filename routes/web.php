<?php

use App\Http\Controllers\Labs\UserCsvImportDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/user-csv-import');
Route::get('/labs/user-csv-import', UserCsvImportDemoController::class)->name('labs.user-csv-import.index');
