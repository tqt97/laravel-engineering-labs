<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class SessionDevicePageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/session-device')
            ->assertOk()
            ->assertSee('Quản lý Session & Thiết bị đăng nhập')
            ->assertSee('feat/session-device/security-rotation');
    }
}
