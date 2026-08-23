<?php

namespace Tests\Feature\Domains\Healthcare;

use App\Labs\Domains\Healthcare\DoctorSlotBookingLab;
use Tests\TestCase;

final class DoctorSlotBookingLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(DoctorSlotBookingLab::class);
        $this->assertSame('doctor-slot-booking', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
