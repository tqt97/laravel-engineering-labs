<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\SkipLockedWorkerLab;
use Tests\TestCase;

final class SkipLockedWorkerLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(SkipLockedWorkerLab::class);
        $this->assertSame('skip-locked-worker', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
