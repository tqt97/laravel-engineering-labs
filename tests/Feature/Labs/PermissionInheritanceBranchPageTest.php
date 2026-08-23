<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class PermissionInheritanceBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/permission-inheritance')->assertOk()->assertSee('Permission Inheritance');
    }
}
