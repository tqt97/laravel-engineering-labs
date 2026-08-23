<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class SoftDeleteLifecyclePageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/soft-delete-lifecycle')
            ->assertOk()
            ->assertSee('Soft Delete, Restore & Retention')
            ->assertSee('feat/soft-delete-lifecycle/retention-purge');
    }
}
