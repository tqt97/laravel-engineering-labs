<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class FederatedSearchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/federated-search')
            ->assertOk()
            ->assertSee('Search nhiều nguồn')
            ->assertSee('feat/federated-search/ranking-strategy');
    }
}
