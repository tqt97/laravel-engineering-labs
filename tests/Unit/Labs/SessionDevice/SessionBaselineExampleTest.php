<?php

namespace Tests\Unit\Labs\SessionDevice;

use App\Labs\SessionDevice\SessionBaselineExample;
use PHPUnit\Framework\TestCase;

final class SessionBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SessionBaselineExample())->revoke(['session_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Session baseline', $result['phase']);
    }
}
