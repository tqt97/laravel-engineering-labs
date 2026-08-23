<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\MarketplaceJourneyLab;
use Tests\TestCase;

final class MarketplaceJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(MarketplaceJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
