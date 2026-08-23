<?php

namespace Tests\Feature\Domains\Sportsbook;

use App\Labs\Domains\Sportsbook\SettlementLedgerLab;
use Tests\TestCase;

final class SettlementLedgerLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(SettlementLedgerLab::class);
        $this->assertSame('settlement-ledger', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
