<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class LabPortalLayoutTest extends TestCase
{
    public function test_portal_exposes_shared_layout_controls(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Laravel Engineering Lab')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('data-mobile-nav-toggle', false);
    }
}
