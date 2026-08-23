<?php

namespace Tests\Unit\Labs\ApiVersioning;

use App\Labs\ApiVersioning\ResponseContractExample;
use PHPUnit\Framework\TestCase;

final class ResponseContractExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ResponseContractExample())->respond(['api_version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Response contract', $result['phase']);
    }
}
