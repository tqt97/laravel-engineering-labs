<?php

namespace Tests\Feature\Domains\Media;

use App\Labs\Domains\Media\PlaybackProgressLab;
use Tests\TestCase;

final class PlaybackProgressLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(PlaybackProgressLab::class);
        $this->assertSame('playback-progress', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
