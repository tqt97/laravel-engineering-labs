<?php

namespace Tests\Unit\Labs\SoftDeleteLifecycle;

use App\Labs\SoftDeleteLifecycle\SoftDeleteStateExample;
use PHPUnit\Framework\TestCase;

final class SoftDeleteStateExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SoftDeleteStateExample())->transition(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Soft delete state', $result['phase']);
    }
}
