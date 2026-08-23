<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ThirdPartySyncBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/third-party-sync')->assertOk()->assertSee('Third Party Sync');
    }
}
