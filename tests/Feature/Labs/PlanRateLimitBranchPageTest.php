<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class PlanRateLimitBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/plan-rate-limit')->assertOk()->assertSee('Plan Rate Limit');
    }
}
