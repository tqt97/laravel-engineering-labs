<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class DataRetentionBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/data-retention')->assertOk()->assertSee('Data Retention');
    }
}
