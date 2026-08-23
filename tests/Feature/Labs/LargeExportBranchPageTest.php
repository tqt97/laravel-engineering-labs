<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class LargeExportBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/large-export')->assertOk()->assertSee('Large Export');
    }
}
