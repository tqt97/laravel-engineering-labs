<?php

namespace Tests\Feature\Levels\Level4;

use App\Labs\Level4\TracePropagationLab;
use Tests\TestCase;

final class TracePropagationLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(TracePropagationLab::class);
        $this->assertSame('trace-propagation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
