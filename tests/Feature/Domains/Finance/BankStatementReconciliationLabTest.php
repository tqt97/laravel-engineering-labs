<?php

namespace Tests\Feature\Domains\Finance;

use App\Labs\Domains\Finance\BankStatementReconciliationLab;
use Tests\TestCase;

final class BankStatementReconciliationLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(BankStatementReconciliationLab::class);
        $this->assertSame('bank-statement-reconciliation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
