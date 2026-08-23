<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class HighScalePageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/high-scale')
            ->assertOk()
            ->assertSee('README — High-scale Architecture')
            ->assertSee('feat/high-scale/architecture-decision');
    }
}
