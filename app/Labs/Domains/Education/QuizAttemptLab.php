<?php

namespace App\Labs\Domains\Education;

use App\Labs\Support\AbstractRoadmapLab;

final class QuizAttemptLab extends AbstractRoadmapLab
{
    protected string $key = 'quiz-attempt';
    protected string $title = "Quiz Attempt State";
    protected string $category = 'Domain · Education · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Quiz c\u00f3 gi\u1edbi h\u1ea1n attempt v\u00e0 th\u1eddi gian";
    protected string $problem = "Quiz c\u00f3 gi\u1edbi h\u1ea1n attempt v\u00e0 th\u1eddi gian";
    protected string $invariant = "Attempt c\u00f3 start/end immutable v\u00e0 kh\u00f4ng submit hai l\u1ea7n";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Attempt c\u00f3 start/end immutable v\u00e0 kh\u00f4ng submit hai l\u1ea7n";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
