<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class CachePageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/cache')
            ->assertOk()
            ->assertSee('README — Cache & Stampede')
            ->assertSee('feat/cache/stale-while-revalidate');
    }
}
