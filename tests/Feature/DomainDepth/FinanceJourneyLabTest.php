<?php

namespace Tests\Feature\DomainDepth;

use App\Labs\DomainDepth\FinanceJourneyLab;
use Tests\TestCase;

final class FinanceJourneyLabTest extends TestCase
{
    public function test_journey_exposes_failure_evidence(): void
    {
        $result = app(FinanceJourneyLab::class)->run(['failure' => 'duplicate']);
        $this->assertNotEmpty($result['evidence'] ?? []);
    }
}
