<?php

namespace Tests\Unit\Labs\PasswordOtp;

use App\Labs\PasswordOtp\PasswordOtpDesign;
use PHPUnit\Framework\TestCase;

final class PasswordOtpDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new PasswordOtpDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('attempt-rate-limit', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
