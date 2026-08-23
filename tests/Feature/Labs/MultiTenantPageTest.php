<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class MultiTenantPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/multi-tenant')
            ->assertOk()
            ->assertSee('Multi-tenant Data Isolation')
            ->assertSee('feat/multi-tenant/boundary-test');
    }
}
