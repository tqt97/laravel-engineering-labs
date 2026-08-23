<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ImportPipelineBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/import-pipeline')->assertOk()->assertSee('Import Pipeline');
    }
}
