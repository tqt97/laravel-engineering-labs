<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ZeroDowntimeMigrationBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/zero-downtime-migration')->assertOk()->assertSee('Zero Downtime Migration');
    }
}
