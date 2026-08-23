<?php

namespace Tests\Unit\Labs\SchedulerCoordination;

use App\Labs\SchedulerCoordination\SingleNodeBaselineExample;
use PHPUnit\Framework\TestCase;

final class SingleNodeBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SingleNodeBaselineExample())->acquire(['lock_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Single-node baseline', $result['phase']);
    }
}
