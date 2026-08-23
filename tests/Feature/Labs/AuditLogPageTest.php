<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class AuditLogPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/audit-log')
            ->assertOk()
            ->assertSee('Audit Log')
            ->assertSee('feat/audit-log/correlation-context');
    }
}
