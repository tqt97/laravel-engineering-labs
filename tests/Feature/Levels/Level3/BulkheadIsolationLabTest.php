<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\BulkheadIsolationLab;
use Tests\TestCase;

final class BulkheadIsolationLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(BulkheadIsolationLab::class);
        $this->assertSame('bulkhead-isolation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
