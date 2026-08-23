<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class EmailVerificationPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/email-verification')
            ->assertOk()
            ->assertSee('Email Verification Token Lifecycle')
            ->assertSee('feat/email-verification/single-consume');
    }
}
