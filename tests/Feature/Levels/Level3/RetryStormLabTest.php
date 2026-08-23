<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\RetryStormLab;
use Tests\TestCase;

final class RetryStormLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(RetryStormLab::class);
        $this->assertSame('retry-storm', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
