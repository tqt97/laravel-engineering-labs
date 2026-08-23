<?php

namespace Tests\Unit\Labs\MoneyValueObject;

use App\Labs\MoneyValueObject\FloatBaselineExample;
use PHPUnit\Framework\TestCase;

final class FloatBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new FloatBaselineExample())->calculate(['amount_minor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Float baseline', $result['phase']);
    }
}
