<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ZeroDowntimeMigrationPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/zero-downtime-migration')
            ->assertOk()
            ->assertSee('Zero-downtime Database Migration')
            ->assertSee('feat/zero-downtime-migration/contract-schema');
    }
}
