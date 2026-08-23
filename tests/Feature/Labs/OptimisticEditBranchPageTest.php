<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class OptimisticEditBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/optimistic-edit')->assertOk()->assertSee('Optimistic Edit');
    }
}
