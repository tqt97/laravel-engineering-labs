<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\RealtimeJourneyLab;
use Tests\TestCase;

final class RealtimeJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(RealtimeJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
