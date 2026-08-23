<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\BlogJourneyLab;
use Tests\TestCase;

final class BlogJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(BlogJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
