<?php

namespace Tests\Unit\Labs\ApiVersioning;

use App\Labs\ApiVersioning\V2AdapterExample;
use PHPUnit\Framework\TestCase;

final class V2AdapterExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new V2AdapterExample())->respond(['api_version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('V2 adapter', $result['phase']);
    }
}
