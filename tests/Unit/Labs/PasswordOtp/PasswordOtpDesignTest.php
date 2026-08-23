<?php

namespace Tests\Unit\Labs\PasswordOtp;

use App\Labs\PasswordOtp\PasswordOtpDesign;
use PHPUnit\Framework\TestCase;

final class PasswordOtpDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new PasswordOtpDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('delivery-strategy', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
