<?php

namespace App\Labs\Domains\Healthcare;

use App\Labs\Support\AbstractRoadmapLab;

final class PatientConsentLab extends AbstractRoadmapLab
{
    protected string $key = 'patient-consent';
    protected string $title = "Patient Consent Version";
    protected string $category = 'Domain · Healthcare · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "Consent thay \u0111\u1ed5i theo version bi\u1ec3u m\u1eabu";
    protected string $problem = "Consent thay \u0111\u1ed5i theo version bi\u1ec3u m\u1eabu";
    protected string $invariant = "Consent ph\u1ea3i g\u1eafn exact document version v\u00e0 timestamp";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Consent ph\u1ea3i g\u1eafn exact document version v\u00e0 timestamp";
    protected string $safeMechanism = "versioned consent + immutable acceptance";
}
