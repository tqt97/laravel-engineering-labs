<?php

namespace Tests\Feature\Labs;

use Tests\TestCase;

final class MediaUploadBranchPageTest extends TestCase
{
    public function test_feature_lab_page_is_available(): void
    {
        $this->get('/labs/media-upload')->assertOk()->assertSee('Media Upload');
    }
}
