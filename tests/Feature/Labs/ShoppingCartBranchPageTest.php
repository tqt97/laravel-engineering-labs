<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ShoppingCartBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/shopping-cart')->assertOk()->assertSee('Shopping Cart');
    }
}
