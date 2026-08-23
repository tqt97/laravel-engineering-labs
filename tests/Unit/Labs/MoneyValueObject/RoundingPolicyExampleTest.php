<?php

namespace Tests\Unit\Labs\MoneyValueObject;

use App\Labs\MoneyValueObject\RoundingPolicyExample;
use PHPUnit\Framework\TestCase;

final class RoundingPolicyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new RoundingPolicyExample())->calculate(['amount_minor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Rounding Policy', $result['phase']);
    }
}
