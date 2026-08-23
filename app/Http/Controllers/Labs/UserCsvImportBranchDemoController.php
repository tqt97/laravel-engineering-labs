<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class UserCsvImportBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('user-csv-import.index', ['title' => 'User CSV Import', 'branch' => 'feat/user-csv-import/template-method', 'phase' => 'template-method', 'feature' => config('user-csv-import')]);
    }
}
