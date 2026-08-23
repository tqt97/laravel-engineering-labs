<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ThirdPartySyncPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/third-party-sync')
            ->assertOk()
            ->assertSee('Đồng bộ dữ liệu API bên thứ ba')
            ->assertSee('feat/third-party-sync/anti-corruption-layer');
    }
}
