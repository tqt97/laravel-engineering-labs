<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\TaxCalculationLab;
use Tests\TestCase;

final class TaxCalculationLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(TaxCalculationLab::class);
        $this->assertSame('tax-calculation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
