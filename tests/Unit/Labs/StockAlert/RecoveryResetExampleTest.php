<?php

namespace Tests\Unit\Labs\StockAlert;

use App\Labs\StockAlert\RecoveryResetExample;
use PHPUnit\Framework\TestCase;

final class RecoveryResetExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new RecoveryResetExample())->evaluate(['stock' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Recovery reset', $result['phase']);
    }
}
