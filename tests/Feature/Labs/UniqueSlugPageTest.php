<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class UniqueSlugPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/unique-slug')
            ->assertOk()
            ->assertSee('Sinh Slug duy nhất dưới concurrency')
            ->assertSee('feat/unique-slug/deterministic-suffix');
    }
}
