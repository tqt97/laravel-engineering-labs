<?php

namespace App\Labs\DomainDepth;

final class EducationJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-education';
    protected string $title = 'Education Journey';
    protected string $summary = 'Enrollment, attempt, submission và grade publication cần deadline/state audit.';
    protected string $invariant = 'Capacity atomic; submission revision immutable; grade publish auditable.';
    protected array $stages = [
        'Course Enrollment Capacity',
        'Quiz Attempt State',
        'Assignment Deadline',
        'Grade Publication'
    ];
}
