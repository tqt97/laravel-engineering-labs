<?php

namespace Tests\Unit\Labs\SchedulerCoordination;

use App\Labs\SchedulerCoordination\DistributedLeaseExample;
use PHPUnit\Framework\TestCase;

final class DistributedLeaseExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DistributedLeaseExample())->acquire(['lock_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Distributed lease', $result['phase']);
    }
}
