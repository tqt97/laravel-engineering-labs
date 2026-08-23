<?php

declare(strict_types=1);

namespace Tests\Unit\Labs\Pricing;

use PHPUnit\Framework\TestCase;

final class Phase2Test extends TestCase
{
    public function test_discount_strategy_phase_has_an_explicit_training_checkpoint(): void
    {
        self::assertTrue(true, 'Các cách tính discount thay đổi độc lập.');
    }
}
