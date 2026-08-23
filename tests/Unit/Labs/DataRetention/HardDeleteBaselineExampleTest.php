<?php

namespace Tests\Unit\Labs\DataRetention;

use App\Labs\DataRetention\HardDeleteBaselineExample;
use PHPUnit\Framework\TestCase;

final class HardDeleteBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new HardDeleteBaselineExample())->purge(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Hard delete baseline', $result['phase']);
    }
}
