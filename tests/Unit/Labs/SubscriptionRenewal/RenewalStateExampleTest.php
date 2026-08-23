<?php

namespace Tests\Unit\Labs\SubscriptionRenewal;

use App\Labs\SubscriptionRenewal\RenewalStateExample;
use PHPUnit\Framework\TestCase;

final class RenewalStateExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new RenewalStateExample())->renew(['period_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Renewal state', $result['phase']);
    }
}
