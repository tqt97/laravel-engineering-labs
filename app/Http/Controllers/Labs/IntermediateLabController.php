<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use App\Labs\Support\LabRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class IntermediateLabController extends Controller
{
    public function show(string $lab, LabRegistry $registry): View
    {
        $current = $registry->find($lab);

        return view('labs.intermediate.show', [
            'lab' => $current,
            'allLabs' => $registry->all(),
        ]);
    }

    public function run(string $lab, Request $request, LabRegistry $registry): JsonResponse
    {
        return response()->json($registry->find($lab)->run($request->all()));
    }

    public function reset(string $lab, LabRegistry $registry): JsonResponse
    {
        return response()->json($registry->find($lab)->reset());
    }
}
