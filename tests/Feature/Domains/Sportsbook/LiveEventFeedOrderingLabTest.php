<?php

namespace Tests\Feature\Domains\Sportsbook;

use App\Labs\Domains\Sportsbook\LiveEventFeedOrderingLab;
use Tests\TestCase;

final class LiveEventFeedOrderingLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(LiveEventFeedOrderingLab::class);
        $this->assertSame('live-event-feed-ordering', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
