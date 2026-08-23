<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class MoneyValueObjectPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/money-value-object')
            ->assertOk()
            ->assertSee('Money & Rounding an toàn')
            ->assertSee('feat/money-value-object/currency-invariant');
    }
}
