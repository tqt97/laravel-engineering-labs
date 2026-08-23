<?php

namespace Tests\Unit\Labs\StockAlert;

use App\Labs\StockAlert\DebounceStateExample;
use PHPUnit\Framework\TestCase;

final class DebounceStateExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DebounceStateExample())->evaluate(['stock' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Debounce state', $result['phase']);
    }
}
