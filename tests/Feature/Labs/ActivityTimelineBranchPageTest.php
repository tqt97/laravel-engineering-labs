<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ActivityTimelineBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/activity-timeline')->assertOk()->assertSee('Activity Timeline');
    }
}
