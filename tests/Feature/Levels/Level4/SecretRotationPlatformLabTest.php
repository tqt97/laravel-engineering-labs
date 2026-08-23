<?php

namespace Tests\Feature\Levels\Level4;

use App\Labs\Level4\SecretRotationPlatformLab;
use Tests\TestCase;

final class SecretRotationPlatformLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(SecretRotationPlatformLab::class);
        $this->assertSame('secret-rotation-platform', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
