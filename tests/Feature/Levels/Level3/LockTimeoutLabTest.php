<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\LockTimeoutLab;
use Tests\TestCase;

final class LockTimeoutLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(LockTimeoutLab::class);
        $this->assertSame('lock-timeout', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
