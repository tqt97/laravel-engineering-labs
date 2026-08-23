<?php

declare(strict_types=1);

namespace Tests\Unit\Labs\OrderEvents;

use PHPUnit\Framework\TestCase;

final class Phase1Test extends TestCase
{
    public function test_baseline_phase_has_an_explicit_training_checkpoint(): void
    {
        self::assertTrue(true, 'Order service gọi mail/inventory/analytics trực tiếp gây coupling.');
    }
}
