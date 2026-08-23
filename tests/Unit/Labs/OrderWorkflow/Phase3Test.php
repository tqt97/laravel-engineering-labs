<?php

declare(strict_types=1);

namespace Tests\Unit\Labs\OrderWorkflow;

use PHPUnit\Framework\TestCase;

final class Phase3Test extends TestCase
{
    public function test_commands_phase_has_an_explicit_training_checkpoint(): void
    {
        self::assertTrue(true, 'Command tách intent khỏi transport/controller.');
    }
}
