<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class BookingPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/booking')
            ->assertOk()
            ->assertSee('README — Booking / Concurrency')
            ->assertSee('feat/booking/contention-observability');
    }
}
