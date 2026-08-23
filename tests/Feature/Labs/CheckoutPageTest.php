<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class CheckoutPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/checkout')
            ->assertOk()
            ->assertSee('Shopping Cart Checkout')
            ->assertSee('feat/checkout/transaction-boundary');
    }
}
