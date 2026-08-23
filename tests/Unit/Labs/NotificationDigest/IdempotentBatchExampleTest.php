<?php

namespace Tests\Unit\Labs\NotificationDigest;

use App\Labs\NotificationDigest\IdempotentBatchExample;
use PHPUnit\Framework\TestCase;

final class IdempotentBatchExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new IdempotentBatchExample())->collect(['notification_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Idempotent batch', $result['phase']);
    }
}
