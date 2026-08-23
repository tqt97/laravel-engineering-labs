<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class FileDeduplicationBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/file-deduplication')->assertOk()->assertSee('File Deduplication');
    }
}
