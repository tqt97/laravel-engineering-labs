<?php

namespace App\Labs\Domains\Healthcare;

use App\Labs\Support\AbstractRoadmapLab;

final class DoctorSlotBookingLab extends AbstractRoadmapLab
{
    protected string $key = 'doctor-slot-booking';
    protected string $title = "Doctor Slot Booking";
    protected string $category = 'Domain · Healthcare · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "Nhi\u1ec1u b\u1ec7nh nh\u00e2n \u0111\u1eb7t c\u00f9ng slot b\u00e1c s\u0129";
    protected string $problem = "Nhi\u1ec1u b\u1ec7nh nh\u00e2n \u0111\u1eb7t c\u00f9ng slot b\u00e1c s\u0129";
    protected string $invariant = "M\u1ed9t doctor/time slot ch\u1ec9 c\u00f3 m\u1ed9t booking active";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: M\u1ed9t doctor/time slot ch\u1ec9 c\u00f3 m\u1ed9t booking active";
    protected string $safeMechanism = "unique/exclusion constraint + transaction";
}
