<?php

namespace Tests\Unit\Labs\ApiVersioning;

use App\Labs\ApiVersioning\V1BaselineExample;
use PHPUnit\Framework\TestCase;

final class V1BaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new V1BaselineExample())->respond(['api_version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('V1 baseline', $result['phase']);
    }
}
