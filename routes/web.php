<?php

use App\Http\Controllers\Labs\FormDraftDemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/labs/form-draft');
Route::get('/labs/form-draft', FormDraftDemoController::class)->name('labs.form-draft.index');
