<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\EducationJourneyLab;
use Tests\TestCase;

final class EducationJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(EducationJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
