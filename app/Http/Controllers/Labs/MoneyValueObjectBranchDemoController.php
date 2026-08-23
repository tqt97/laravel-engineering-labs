<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class MoneyValueObjectBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('money-value-object.index', ['title' => 'Money Value Object', 'branch' => 'feat/money-value-object/money-value-object', 'phase' => 'money-value-object', 'feature' => config('money-value-object')]);
    }
}
