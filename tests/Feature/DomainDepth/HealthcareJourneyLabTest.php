<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\HealthcareJourneyLab;
use Tests\TestCase;

final class HealthcareJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(HealthcareJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
