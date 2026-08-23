<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class NotificationDigestPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/notification-digest')
            ->assertOk()
            ->assertSee('Notification Digest & Batching')
            ->assertSee('feat/notification-digest/idempotent-batch');
    }
}
