<?php

namespace Tests\Unit\Labs\EmailVerification;

use App\Labs\EmailVerification\HashedExpiringTokenExample;
use PHPUnit\Framework\TestCase;

final class HashedExpiringTokenExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new HashedExpiringTokenExample())->verify(['token_hash' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Hashed expiring token', $result['phase']);
    }
}
