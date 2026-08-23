<?php

namespace Tests\Unit\Labs\MultiTenant;

use App\Labs\MultiTenant\CompositeConstraintExample;
use PHPUnit\Framework\TestCase;

final class CompositeConstraintExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new CompositeConstraintExample())->scope(['tenant_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Composite constraint', $result['phase']);
    }
}
