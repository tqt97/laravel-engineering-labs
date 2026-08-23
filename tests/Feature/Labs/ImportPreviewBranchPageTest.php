<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ImportPreviewBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/import-preview')->assertOk()->assertSee('Import Preview');
    }
}
