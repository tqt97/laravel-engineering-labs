<?php

namespace Tests\Unit\Labs\MoneyValueObject;

use App\Labs\MoneyValueObject\MoneyValueObjectExample;
use PHPUnit\Framework\TestCase;

final class MoneyValueObjectExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new MoneyValueObjectExample())->calculate(['amount_minor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Money Value Object', $result['phase']);
    }
}
