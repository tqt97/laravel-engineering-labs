<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class DocumentAccessBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/document-access')->assertOk()->assertSee('Document Access');
    }
}
