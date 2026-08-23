<?php

namespace Tests\Unit\Labs\OrderNumber;

use App\Labs\OrderNumber\CountBaselineExample;
use PHPUnit\Framework\TestCase;

final class CountBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new CountBaselineExample())->next(['sequence_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Count baseline', $result['phase']);
    }
}
