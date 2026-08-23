<?php

namespace Tests\Unit\Labs\SchedulerCoordination;

use App\Labs\SchedulerCoordination\FailureRecoveryExample;
use PHPUnit\Framework\TestCase;

final class FailureRecoveryExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new FailureRecoveryExample())->acquire(['lock_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Lease recovery', $result['phase']);
    }
}
