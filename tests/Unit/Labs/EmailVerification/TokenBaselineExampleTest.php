<?php

namespace Tests\Unit\Labs\EmailVerification;

use App\Labs\EmailVerification\TokenBaselineExample;
use PHPUnit\Framework\TestCase;

final class TokenBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new TokenBaselineExample())->verify(['token_hash' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Token baseline', $result['phase']);
    }
}
