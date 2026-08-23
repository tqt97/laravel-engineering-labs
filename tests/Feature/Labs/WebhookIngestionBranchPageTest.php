<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class WebhookIngestionBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/webhook-ingestion')->assertOk()->assertSee('Webhook Ingestion');
    }
}
