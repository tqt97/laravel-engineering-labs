<?php

namespace Tests\Feature\Domains\Social;

use App\Labs\Domains\Social\ReactionCounterLab;
use Tests\TestCase;

final class ReactionCounterLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ReactionCounterLab::class);
        $this->assertSame('reaction-counter', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
