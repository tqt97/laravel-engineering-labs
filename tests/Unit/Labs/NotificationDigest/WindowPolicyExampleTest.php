<?php

namespace Tests\Unit\Labs\NotificationDigest;

use App\Labs\NotificationDigest\WindowPolicyExample;
use PHPUnit\Framework\TestCase;

final class WindowPolicyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new WindowPolicyExample())->collect(['notification_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Window policy', $result['phase']);
    }
}
