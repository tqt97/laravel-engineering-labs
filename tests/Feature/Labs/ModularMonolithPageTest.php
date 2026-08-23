<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ModularMonolithPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/modular-monolith')
            ->assertOk()
            ->assertSee('README — Modular Monolith')
            ->assertSee('feat/modular-monolith/boundary-tests');
    }
}
