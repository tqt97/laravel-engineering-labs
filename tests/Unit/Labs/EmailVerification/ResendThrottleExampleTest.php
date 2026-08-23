<?php

namespace Tests\Unit\Labs\EmailVerification;

use App\Labs\EmailVerification\ResendThrottleExample;
use PHPUnit\Framework\TestCase;

final class ResendThrottleExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ResendThrottleExample())->verify(['token_hash' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Resend throttle', $result['phase']);
    }
}
