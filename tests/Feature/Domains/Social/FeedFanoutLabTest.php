<?php

namespace Tests\Feature\Domains\Social;

use App\Labs\Domains\Social\FeedFanoutLab;
use Tests\TestCase;

final class FeedFanoutLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(FeedFanoutLab::class);
        $this->assertSame('feed-fanout', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
