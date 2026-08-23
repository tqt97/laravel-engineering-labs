<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class AppointmentConflictBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/appointment-conflict')->assertOk()->assertSee('Appointment Conflict');
    }
}
