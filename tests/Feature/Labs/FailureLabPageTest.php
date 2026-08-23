<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class FailureLabPageTest extends TestCase
{
    public function test_failure_lab_portal_is_available(): void
    {
        $this->get('/labs/failure')
            ->assertOk()
            ->assertSee('Executable Failure Labs')
            ->assertSee('Concurrency')
            ->assertSee('Idempotency');
    }
}
