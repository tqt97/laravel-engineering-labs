<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class StockAlertPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/stock-alert')
            ->assertOk()
            ->assertSee('Low-stock Alert chống spam')
            ->assertSee('feat/stock-alert/recovery-reset');
    }
}
