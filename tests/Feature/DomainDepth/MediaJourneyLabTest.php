<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\MediaJourneyLab;
use Tests\TestCase;

final class MediaJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(MediaJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
