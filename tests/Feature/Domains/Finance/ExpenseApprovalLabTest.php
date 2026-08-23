<?php

namespace Tests\Feature\Domains\Finance;

use App\Labs\Domains\Finance\ExpenseApprovalLab;
use Tests\TestCase;

final class ExpenseApprovalLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ExpenseApprovalLab::class);
        $this->assertSame('expense-approval', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
