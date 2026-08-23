<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class EmailVerificationBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/email-verification')->assertOk()->assertSee('Email Verification');
    }
}
