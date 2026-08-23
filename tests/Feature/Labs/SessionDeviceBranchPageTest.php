<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class SessionDeviceBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/session-device')->assertOk()->assertSee('Session Device');
    }
}
