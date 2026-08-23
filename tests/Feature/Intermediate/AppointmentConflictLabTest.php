<?php

namespace Tests\Feature\Intermediate;

use App\Labs\Intermediate\AppointmentConflictLab;
use Tests\TestCase;

final class AppointmentConflictLabTest extends TestCase
{
    public function test_lab_returns_structured_evidence(): void
    {
        $result = $this->app->make(AppointmentConflictLab::class)->run([]);
        $this->assertNotSame('baseline', $result['outcome']);
        $this->assertArrayHasKey('metrics', $result);
        $this->assertArrayHasKey('evidence', $result);
    }
}
