<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ApprovalDelegationBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/approval-delegation')->assertOk()->assertSee('Approval Delegation');
    }
}
