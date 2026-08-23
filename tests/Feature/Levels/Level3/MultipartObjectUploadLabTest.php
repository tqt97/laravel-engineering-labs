<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\MultipartObjectUploadLab;
use Tests\TestCase;

final class MultipartObjectUploadLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(MultipartObjectUploadLab::class);
        $this->assertSame('multipart-object-upload', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
