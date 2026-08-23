<?php

namespace Tests\Feature\Domains\Media;

use App\Labs\Domains\Media\LiveStreamSessionLab;
use Tests\TestCase;

final class LiveStreamSessionLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(LiveStreamSessionLab::class);
        $this->assertSame('live-stream-session', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
