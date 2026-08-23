<?php

namespace Tests\Feature\Domains\Saas;

use App\Labs\Domains\Saas\PlanChangeProrationLab;
use Tests\TestCase;

final class PlanChangeProrationLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(PlanChangeProrationLab::class);
        $this->assertSame('plan-change-proration', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
