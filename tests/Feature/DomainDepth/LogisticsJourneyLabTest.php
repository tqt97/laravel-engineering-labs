<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\LogisticsJourneyLab;
use Tests\TestCase;

final class LogisticsJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(LogisticsJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
