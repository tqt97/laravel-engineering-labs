<?php

namespace App\Labs\Domains\Education;

use App\Labs\Support\AbstractRoadmapLab;

final class CourseEnrollmentLab extends AbstractRoadmapLab
{
    protected string $key = 'course-enrollment';
    protected string $title = "Course Enrollment Capacity";
    protected string $category = 'Domain · Education · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Kh\u00f3a h\u1ecdc gi\u1edbi h\u1ea1n s\u1ed1 h\u1ecdc vi\u00ean";
    protected string $problem = "Kh\u00f3a h\u1ecdc gi\u1edbi h\u1ea1n s\u1ed1 h\u1ecdc vi\u00ean";
    protected string $invariant = "Enrollment confirmed kh\u00f4ng v\u01b0\u1ee3t capacity";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Enrollment confirmed kh\u00f4ng v\u01b0\u1ee3t capacity";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
