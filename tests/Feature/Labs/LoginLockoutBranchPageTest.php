<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class LoginLockoutBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/login-lockout')->assertOk()->assertSee('Login Lockout');
    }
}
