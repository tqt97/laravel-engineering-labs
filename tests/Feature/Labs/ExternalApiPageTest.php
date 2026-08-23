<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ExternalApiPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/external-api')
            ->assertOk()
            ->assertSee('README — External API Resilience')
            ->assertSee('feat/external-api/rate-limit-observability');
    }
}
