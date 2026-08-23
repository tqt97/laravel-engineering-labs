<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class FormDraftBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/form-draft')->assertOk()->assertSee('Form Draft');
    }
}
