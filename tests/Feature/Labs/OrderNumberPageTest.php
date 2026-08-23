<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class OrderNumberPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/order-number')
            ->assertOk()
            ->assertSee('Sinh mã đơn hàng an toàn')
            ->assertSee('feat/order-number/format-strategy');
    }
}
