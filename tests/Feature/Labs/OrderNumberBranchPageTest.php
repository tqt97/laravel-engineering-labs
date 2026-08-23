<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class OrderNumberBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/order-number')->assertOk()->assertSee('Order Number');
    }
}
