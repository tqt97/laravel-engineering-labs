<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class PaginationPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/pagination')
            ->assertOk()
            ->assertSee('Pagination ổn định cho dữ liệu lớn')
            ->assertSee('feat/pagination/index-aware-query');
    }
}
