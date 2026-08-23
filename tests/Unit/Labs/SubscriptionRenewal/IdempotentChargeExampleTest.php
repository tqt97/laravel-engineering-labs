<?php

namespace Tests\Unit\Labs\SubscriptionRenewal;

use App\Labs\SubscriptionRenewal\IdempotentChargeExample;
use PHPUnit\Framework\TestCase;

final class IdempotentChargeExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new IdempotentChargeExample())->renew(['period_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Idempotent charge', $result['phase']);
    }
}
