<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class SubscriptionRenewalBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/subscription-renewal')->assertOk()->assertSee('Subscription Renewal');
    }
}
