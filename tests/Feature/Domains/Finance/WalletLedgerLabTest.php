<?php

namespace Tests\Feature\Domains\Finance;

use App\Labs\Domains\Finance\WalletLedgerLab;
use Tests\TestCase;

final class WalletLedgerLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(WalletLedgerLab::class);
        $this->assertSame('wallet-ledger', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
