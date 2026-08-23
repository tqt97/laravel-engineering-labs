<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ShippingFeePageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/shipping-fee')
            ->assertOk()
            ->assertSee('Shipping Fee Calculator')
            ->assertSee('feat/shipping-fee/selection-policy');
    }
}
