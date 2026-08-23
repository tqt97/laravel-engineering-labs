<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class PricingPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/pricing')
            ->assertOk()
            ->assertSee('README — Pricing Engine')
            ->assertSee('feat/pricing/audit-breakdown');
    }
}
