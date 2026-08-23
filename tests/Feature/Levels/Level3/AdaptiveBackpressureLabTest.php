<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\AdaptiveBackpressureLab;
use Tests\TestCase;

final class AdaptiveBackpressureLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(AdaptiveBackpressureLab::class);
        $this->assertSame('adaptive-backpressure', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
