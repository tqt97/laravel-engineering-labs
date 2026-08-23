<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class TimezoneBookingBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/timezone-booking')->assertOk()->assertSee('Timezone Booking');
    }
}
