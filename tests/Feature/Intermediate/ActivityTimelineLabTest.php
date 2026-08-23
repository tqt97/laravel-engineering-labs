<?php

namespace Tests\Feature\Intermediate;

use App\Labs\Intermediate\ActivityTimelineLab;
use Tests\TestCase;

final class ActivityTimelineLabTest extends TestCase
{
    public function test_lab_returns_structured_evidence(): void
    {
        $result = $this->app->make(ActivityTimelineLab::class)->run([]);
        $this->assertNotSame('baseline', $result['outcome']);
        $this->assertArrayHasKey('metrics', $result);
        $this->assertArrayHasKey('evidence', $result);
    }
}
