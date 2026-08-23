<?php

namespace Tests\Unit\Labs\StockAlert;

use App\Labs\StockAlert\InlineBaselineExample;
use PHPUnit\Framework\TestCase;

final class InlineBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new InlineBaselineExample())->evaluate(['stock' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Inline baseline', $result['phase']);
    }
}
