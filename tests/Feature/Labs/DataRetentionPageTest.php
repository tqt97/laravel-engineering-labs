<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class DataRetentionPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/data-retention')
            ->assertOk()
            ->assertSee('Data Retention & Purge')
            ->assertSee('feat/data-retention/audited-purge');
    }
}
