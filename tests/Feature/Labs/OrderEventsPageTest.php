<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class OrderEventsPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/order-events')
            ->assertOk()
            ->assertSee('README — Order Events & Outbox')
            ->assertSee('feat/order-events/idempotent-consumer');
    }
}
