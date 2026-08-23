<?php

namespace Tests\Unit\Labs\SchedulerCoordination;

use App\Labs\SchedulerCoordination\WithoutOverlapExample;
use PHPUnit\Framework\TestCase;

final class WithoutOverlapExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new WithoutOverlapExample())->acquire(['lock_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Without overlap', $result['phase']);
    }
}
