<?php

namespace Tests\Feature\Levels\Level4;

use App\Labs\Level4\EventDrivenReservationLab;
use Tests\TestCase;

final class EventDrivenReservationLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(EventDrivenReservationLab::class);
        $this->assertSame('event-driven-reservation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
