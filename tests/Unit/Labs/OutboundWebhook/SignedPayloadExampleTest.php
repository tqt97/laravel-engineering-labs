<?php

namespace Tests\Unit\Labs\OutboundWebhook;

use App\Labs\OutboundWebhook\SignedPayloadExample;
use PHPUnit\Framework\TestCase;

final class SignedPayloadExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SignedPayloadExample())->deliver(['delivery_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Signed payload', $result['phase']);
    }
}
