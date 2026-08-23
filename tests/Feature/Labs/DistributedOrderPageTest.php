<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class DistributedOrderPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/distributed-order')
            ->assertOk()
            ->assertSee('README — Distributed Order / Saga')
            ->assertSee('feat/distributed-order/idempotent-messages');
    }
}
