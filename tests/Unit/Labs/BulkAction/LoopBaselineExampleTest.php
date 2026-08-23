<?php

namespace Tests\Unit\Labs\BulkAction;

use App\Labs\BulkAction\LoopBaselineExample;
use PHPUnit\Framework\TestCase;

final class LoopBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new LoopBaselineExample())->dispatch(['batch_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Loop baseline', $result['phase']);
    }
}
