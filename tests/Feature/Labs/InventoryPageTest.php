<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class InventoryPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/inventory')
            ->assertOk()
            ->assertSee('README — Inventory Consistency')
            ->assertSee('feat/inventory/concurrency-control');
    }
}
