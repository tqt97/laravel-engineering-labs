<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ReportExportBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/report-export')->assertOk()->assertSee('Report Export');
    }
}
