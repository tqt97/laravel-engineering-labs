<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\SocialJourneyLab;
use Tests\TestCase;

final class SocialJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(SocialJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
