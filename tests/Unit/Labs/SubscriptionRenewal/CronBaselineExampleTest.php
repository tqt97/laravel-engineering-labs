<?php

namespace Tests\Unit\Labs\SubscriptionRenewal;

use App\Labs\SubscriptionRenewal\CronBaselineExample;
use PHPUnit\Framework\TestCase;

final class CronBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new CronBaselineExample())->renew(['period_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Cron baseline', $result['phase']);
    }
}
