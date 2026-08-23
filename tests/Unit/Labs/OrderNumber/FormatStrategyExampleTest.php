<?php

namespace Tests\Unit\Labs\OrderNumber;

use App\Labs\OrderNumber\FormatStrategyExample;
use PHPUnit\Framework\TestCase;

final class FormatStrategyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new FormatStrategyExample())->next(['sequence_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Format strategy', $result['phase']);
    }
}
