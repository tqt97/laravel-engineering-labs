<?php

namespace Tests\Unit\Labs\OutboundWebhook;

use App\Labs\OutboundWebhook\RetryPolicyExample;
use PHPUnit\Framework\TestCase;

final class RetryPolicyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new RetryPolicyExample())->deliver(['delivery_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Retry policy', $result['phase']);
    }
}
