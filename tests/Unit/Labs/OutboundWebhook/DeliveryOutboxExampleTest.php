<?php

namespace Tests\Unit\Labs\OutboundWebhook;

use App\Labs\OutboundWebhook\DeliveryOutboxExample;
use PHPUnit\Framework\TestCase;

final class DeliveryOutboxExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DeliveryOutboxExample())->deliver(['delivery_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Delivery outbox', $result['phase']);
    }
}
