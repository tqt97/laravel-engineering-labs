<?php

namespace App\Labs\Domains\Healthcare;

use App\Labs\Support\AbstractRoadmapLab;

final class AppointmentReminderLab extends AbstractRoadmapLab
{
    protected string $key = 'appointment-reminder';
    protected string $title = "Appointment Reminder";
    protected string $category = 'Domain · Healthcare · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Nh\u1eafc l\u1ecbch kh\u00e1m qua nhi\u1ec1u k\u00eanh";
    protected string $problem = "Nh\u1eafc l\u1ecbch kh\u00e1m qua nhi\u1ec1u k\u00eanh";
    protected string $invariant = "M\u1ed7i appointment/reminder window ch\u1ec9 g\u1eedi m\u1ed9t notification canonical";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: M\u1ed7i appointment/reminder window ch\u1ec9 g\u1eedi m\u1ed9t notification canonical";
    protected string $safeMechanism = "dedupe key + notification schedule";
}
