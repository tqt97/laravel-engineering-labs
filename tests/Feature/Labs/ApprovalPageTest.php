<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ApprovalPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/approval')
            ->assertOk()
            ->assertSee('README — Approval Workflow')
            ->assertSee('feat/approval/escalation');
    }
}
