<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class StockAlertBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/stock-alert')->assertOk()->assertSee('Stock Alert');
    }
}
