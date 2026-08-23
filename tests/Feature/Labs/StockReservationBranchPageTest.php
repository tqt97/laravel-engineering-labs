<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class StockReservationBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/stock-reservation')->assertOk()->assertSee('Stock Reservation');
    }
}
