<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class ValidationPipelinePageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/validation-pipeline')
            ->assertOk()
            ->assertSee('Data Validation nhiều bước')
            ->assertSee('feat/validation-pipeline/error-aggregation');
    }
}
