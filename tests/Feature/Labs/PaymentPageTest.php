<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class PaymentPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/payment')
            ->assertOk()
            ->assertSee('README — Payment Processing')
            ->assertSee('feat/payment/reconciliation');
    }
}
