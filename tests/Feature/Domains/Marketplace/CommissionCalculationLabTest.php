<?php

namespace Tests\Feature\Domains\Marketplace;

use App\Labs\Domains\Marketplace\CommissionCalculationLab;
use Tests\TestCase;

final class CommissionCalculationLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(CommissionCalculationLab::class);
        $this->assertSame('commission-calculation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
