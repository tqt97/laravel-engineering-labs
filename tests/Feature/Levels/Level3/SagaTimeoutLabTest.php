<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\SagaTimeoutLab;
use Tests\TestCase;

final class SagaTimeoutLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(SagaTimeoutLab::class);
        $this->assertSame('saga-timeout', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
