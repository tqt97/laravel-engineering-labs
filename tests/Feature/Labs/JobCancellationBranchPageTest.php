<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class JobCancellationBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/job-cancellation')->assertOk()->assertSee('Job Cancellation');
    }
}
