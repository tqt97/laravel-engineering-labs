<?php

namespace Tests\Unit\Labs\MultiTenant;

use App\Labs\MultiTenant\BoundaryTestExample;
use PHPUnit\Framework\TestCase;

final class BoundaryTestExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new BoundaryTestExample())->scope(['tenant_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Boundary test', $result['phase']);
    }
}
