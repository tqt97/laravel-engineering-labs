<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class AsyncSearchIndexBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/async-search-index')->assertOk()->assertSee('Async Search Index');
    }
}
