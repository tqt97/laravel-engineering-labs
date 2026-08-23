<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class NotificationPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/notification')
            ->assertOk()
            ->assertSee('README — Multi-channel Notification')
            ->assertSee('feat/notification/final');
    }
}
