<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class UserCsvImportPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/user-csv-import')
            ->assertOk()
            ->assertSee('Import user từ CSV')
            ->assertSee('feat/user-csv-import/row-pipeline');
    }
}
