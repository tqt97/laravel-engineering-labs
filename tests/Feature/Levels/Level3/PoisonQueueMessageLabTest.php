<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\PoisonQueueMessageLab;
use Tests\TestCase;

final class PoisonQueueMessageLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(PoisonQueueMessageLab::class);
        $this->assertSame('poison-queue-message', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
