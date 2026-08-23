<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class AppointmentConflictBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('appointment-conflict.index', ['title' => 'Appointment Conflict', 'branch' => 'feat/appointment-conflict/baseline', 'phase' => 'baseline', 'feature' => config('lab-appointment-conflict')]);
    }
}
