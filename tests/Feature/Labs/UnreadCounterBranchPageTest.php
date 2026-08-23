<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class UnreadCounterBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/unread-counter')->assertOk()->assertSee('Unread Counter');
    }
}
