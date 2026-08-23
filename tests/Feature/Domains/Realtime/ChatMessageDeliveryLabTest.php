<?php

namespace Tests\Feature\Domains\Realtime;

use App\Labs\Domains\Realtime\ChatMessageDeliveryLab;
use Tests\TestCase;

final class ChatMessageDeliveryLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ChatMessageDeliveryLab::class);
        $this->assertSame('chat-message-delivery', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
