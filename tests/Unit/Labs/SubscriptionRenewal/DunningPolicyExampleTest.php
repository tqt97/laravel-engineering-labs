<?php

namespace Tests\Unit\Labs\SubscriptionRenewal;

use App\Labs\SubscriptionRenewal\DunningPolicyExample;
use PHPUnit\Framework\TestCase;

final class DunningPolicyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DunningPolicyExample())->renew(['period_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Dunning policy', $result['phase']);
    }
}
