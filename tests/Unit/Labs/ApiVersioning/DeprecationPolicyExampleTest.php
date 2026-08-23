<?php

namespace Tests\Unit\Labs\ApiVersioning;

use App\Labs\ApiVersioning\DeprecationPolicyExample;
use PHPUnit\Framework\TestCase;

final class DeprecationPolicyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DeprecationPolicyExample())->respond(['api_version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Deprecation policy', $result['phase']);
    }
}
