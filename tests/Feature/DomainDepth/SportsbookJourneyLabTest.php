<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\SportsbookJourneyLab;
use Tests\TestCase;

final class SportsbookJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(SportsbookJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
