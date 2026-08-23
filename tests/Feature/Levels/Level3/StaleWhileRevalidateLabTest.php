<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\StaleWhileRevalidateLab;
use Tests\TestCase;

final class StaleWhileRevalidateLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(StaleWhileRevalidateLab::class);
        $this->assertSame('stale-while-revalidate', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
