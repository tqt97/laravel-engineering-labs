<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class BulkDeleteUndoBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/bulk-delete-undo')->assertOk()->assertSee('Bulk Delete Undo');
    }
}
