<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class PermissionInheritanceBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('permission-inheritance.index', ['title' => 'Permission Inheritance', 'branch' => 'feat/permission-inheritance/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-permission-inheritance')]);
    }
}
