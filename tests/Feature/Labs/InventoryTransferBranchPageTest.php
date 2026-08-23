<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class InventoryTransferBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/inventory-transfer')->assertOk()->assertSee('Inventory Transfer');
    }
}
