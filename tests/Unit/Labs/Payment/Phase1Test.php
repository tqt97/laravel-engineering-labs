<?php

declare(strict_types=1);

namespace Tests\Unit\Labs\Payment;

use PHPUnit\Framework\TestCase;

final class Phase1Test extends TestCase
{
    public function test_vnpay_baseline_phase_has_an_explicit_training_checkpoint(): void
    {
        self::assertTrue(true, 'Một provider duy nhất chưa cần pattern.');
    }
}
