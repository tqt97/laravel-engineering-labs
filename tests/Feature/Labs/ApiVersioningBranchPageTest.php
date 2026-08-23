<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ApiVersioningBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/api-versioning')->assertOk()->assertSee('API Versioning');
    }
}
