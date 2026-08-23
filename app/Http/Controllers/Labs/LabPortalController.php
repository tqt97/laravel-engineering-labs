<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use App\Labs\Support\LabRegistry;
use Illuminate\View\View;

final class LabPortalController extends Controller
{
    public function index(LabRegistry $registry): View
    {
        $groups = [];
        foreach ($registry->all() as $lab) {
            $groups[$lab->category()][] = $lab;
        }

        return view('labs.portal', compact('groups'));
    }
}
