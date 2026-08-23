<?php

namespace Tests\Feature\Levels\Level4;

use App\Labs\Level4\CanaryConfigRolloutLab;
use Tests\TestCase;

final class CanaryConfigRolloutLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(CanaryConfigRolloutLab::class);
        $this->assertSame('canary-config-rollout', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
