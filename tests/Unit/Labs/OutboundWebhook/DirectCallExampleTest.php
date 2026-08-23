<?php

namespace Tests\Unit\Labs\OutboundWebhook;

use App\Labs\OutboundWebhook\DirectCallExample;
use PHPUnit\Framework\TestCase;

final class DirectCallExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DirectCallExample())->deliver(['delivery_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Direct call', $result['phase']);
    }
}
