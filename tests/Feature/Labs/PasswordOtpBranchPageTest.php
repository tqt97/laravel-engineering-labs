<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class PasswordOtpBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/password-otp')->assertOk()->assertSee('Password OTP');
    }
}
