<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\CompensationFailureLab;
use Tests\TestCase;

final class CompensationFailureLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(CompensationFailureLab::class);
        $this->assertSame('compensation-failure', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
