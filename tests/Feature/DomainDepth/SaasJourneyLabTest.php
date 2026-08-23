<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\SaasJourneyLab;
use Tests\TestCase;

final class SaasJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(SaasJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
