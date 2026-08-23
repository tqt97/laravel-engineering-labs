<?php

namespace Tests\Feature\Levels\Level1;

use App\Labs\Level1\SoIaChiLab;
use Tests\TestCase;

final class SoIaChiLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(SoIaChiLab::class);
        $this->assertSame('so-ia-chi', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
