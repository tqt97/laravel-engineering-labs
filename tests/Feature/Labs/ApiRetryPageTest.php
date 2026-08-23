<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ApiRetryPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/api-retry')
            ->assertOk()
            ->assertSee('Retry External API')
            ->assertSee('feat/api-retry/circuit-breaker');
    }
}
