<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class CacheBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/cache')->assertOk()->assertSee('Cache');
    }
}
