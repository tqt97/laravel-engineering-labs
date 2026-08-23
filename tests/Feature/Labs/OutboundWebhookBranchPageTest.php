<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class OutboundWebhookBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/outbound-webhook')->assertOk()->assertSee('Outbound Webhook');
    }
}
