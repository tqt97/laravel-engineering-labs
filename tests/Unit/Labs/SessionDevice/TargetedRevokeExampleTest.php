<?php

namespace Tests\Unit\Labs\SessionDevice;

use App\Labs\SessionDevice\TargetedRevokeExample;
use PHPUnit\Framework\TestCase;

final class TargetedRevokeExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new TargetedRevokeExample())->revoke(['session_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Targeted revoke', $result['phase']);
    }
}
