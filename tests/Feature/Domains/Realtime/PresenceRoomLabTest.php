<?php

namespace Tests\Feature\Domains\Realtime;

use App\Labs\Domains\Realtime\PresenceRoomLab;
use Tests\TestCase;

final class PresenceRoomLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(PresenceRoomLab::class);
        $this->assertSame('presence-room', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
