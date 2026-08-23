<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class WebhookIngestionPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/webhook-ingestion')
            ->assertOk()
            ->assertSee('Webhook Ingestion an toàn')
            ->assertSee('feat/webhook-ingestion/async-processing');
    }
}
