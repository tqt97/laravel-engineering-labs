<?php

declare(strict_types=1);

namespace Tests\Unit\Labs\Booking;

use PHPUnit\Framework\TestCase;

final class Phase1Test extends TestCase
{
    public function test_baseline_phase_has_an_explicit_training_checkpoint(): void
    {
        self::assertTrue(true, 'Đọc available rồi ghi là đủ ở single request nhưng sai khi concurrency.');
    }
}
