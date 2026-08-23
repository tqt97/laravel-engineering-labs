<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class TenantConfigRolloutBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/tenant-config-rollout')->assertOk()->assertSee('Tenant Config Rollout');
    }
}
