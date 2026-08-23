<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class PaymentReconciliationBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/payment-reconciliation')->assertOk()->assertSee('Payment Reconciliation');
    }
}
