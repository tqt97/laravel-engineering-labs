<?php

namespace Tests\Unit\Labs\MediaUpload;

use App\Labs\MediaUpload\MediaUploadDesign;
use PHPUnit\Framework\TestCase;

final class MediaUploadDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new MediaUploadDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('processing-pipeline', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
