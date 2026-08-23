<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\AbandonedCartReminderLab;
use Tests\TestCase;

final class AbandonedCartReminderLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(AbandonedCartReminderLab::class);
        $this->assertSame('abandoned-cart-reminder', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
