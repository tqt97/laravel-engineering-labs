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
        $docPath = 'docs/intermediate/'.$lab.'/README.md';

        $category = method_exists($lab, 'category')
            ? $lab
            : null;

        if (is_string($category)) {
            if (str_starts_with($category, 'Level ')) {
                $level = strtolower(str_replace(' ', '-', $category));

                $docPath = "docs/levels/{$level}/{$lab}/README.md";
            }

            if (str_starts_with($category, 'Domain · ')) {
                $parts = array_map('trim', explode('·', $category));

                if (isset($parts[1])) {
                    $domain = \Illuminate\Support\Str::slug($parts[1]);

                    $docPath = "docs/domains/{$domain}/{$lab}/README.md";
                }
            }
        }

        return view('labs.intermediate.show', [
            'lab' => $current,
            'allLabs' => $registry->all(),
            'docPath' => $docPath,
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
