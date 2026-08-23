<?php

namespace Tests\Unit\Labs\MoneyValueObject;

use App\Labs\MoneyValueObject\CurrencyInvariantExample;
use PHPUnit\Framework\TestCase;

final class CurrencyInvariantExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new CurrencyInvariantExample())->calculate(['amount_minor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Currency invariant', $result['phase']);
    }
}
