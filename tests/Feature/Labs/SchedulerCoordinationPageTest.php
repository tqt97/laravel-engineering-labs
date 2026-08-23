<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class SchedulerCoordinationPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/scheduler-coordination')
            ->assertOk()
            ->assertSee('Scheduler Coordination & Distributed Lock')
            ->assertSee('feat/scheduler-coordination/failure-recovery');
    }
}
