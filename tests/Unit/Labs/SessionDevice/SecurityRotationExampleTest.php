<?php

namespace Tests\Unit\Labs\SessionDevice;

use App\Labs\SessionDevice\SecurityRotationExample;
use PHPUnit\Framework\TestCase;

final class SecurityRotationExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SecurityRotationExample())->revoke(['session_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Security rotation', $result['phase']);
    }
}
