<?php

namespace Tests\Feature\Domains\Finance;

use App\Labs\Domains\Finance\MonthlyClosingLab;
use Tests\TestCase;

final class MonthlyClosingLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(MonthlyClosingLab::class);
        $this->assertSame('monthly-closing', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
