<?php

namespace Tests\Feature\Domains\Realtime;

use App\Labs\Domains\Realtime\TypingIndicatorLab;
use Tests\TestCase;

final class TypingIndicatorLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(TypingIndicatorLab::class);
        $this->assertSame('typing-indicator', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
