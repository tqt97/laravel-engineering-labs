<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class FeatureFlagBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/feature-flag')->assertOk()->assertSee('Feature Flag');
    }
}
