<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class UserCsvImportBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/user-csv-import')->assertOk()->assertSee('User CSV Import');
    }
}
