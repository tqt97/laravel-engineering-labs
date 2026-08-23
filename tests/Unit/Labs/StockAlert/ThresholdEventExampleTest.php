<?php

namespace Tests\Unit\Labs\StockAlert;

use App\Labs\StockAlert\ThresholdEventExample;
use PHPUnit\Framework\TestCase;

final class ThresholdEventExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ThresholdEventExample())->evaluate(['stock' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Threshold event', $result['phase']);
    }
}
