<?php

namespace Tests\Unit\Labs\NotificationDigest;

use App\Labs\NotificationDigest\ImmediateBaselineExample;
use PHPUnit\Framework\TestCase;

final class ImmediateBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ImmediateBaselineExample())->collect(['notification_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Immediate baseline', $result['phase']);
    }
}
