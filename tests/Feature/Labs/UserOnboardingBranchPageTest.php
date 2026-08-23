<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class UserOnboardingBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/user-onboarding')->assertOk()->assertSee('User Onboarding');
    }
}
