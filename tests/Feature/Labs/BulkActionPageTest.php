<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class BulkActionPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/bulk-action')
            ->assertOk()
            ->assertSee('Bulk Action có Partial Result')
            ->assertSee('feat/bulk-action/partial-result');
    }
}
