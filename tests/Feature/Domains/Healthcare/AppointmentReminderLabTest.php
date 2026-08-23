<?php

namespace Tests\Feature\Domains\Healthcare;

use App\Labs\Domains\Healthcare\AppointmentReminderLab;
use Tests\TestCase;

final class AppointmentReminderLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(AppointmentReminderLab::class);
        $this->assertSame('appointment-reminder', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
