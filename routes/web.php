<?php

use App\Http\Controllers\Labs\InvoiceDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/invoice');
Route::get('/labs/invoice', InvoiceDemoController::class)->name('labs.invoice.index');
