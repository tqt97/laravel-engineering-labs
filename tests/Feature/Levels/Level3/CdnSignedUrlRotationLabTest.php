<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\CdnSignedUrlRotationLab;
use Tests\TestCase;

final class CdnSignedUrlRotationLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(CdnSignedUrlRotationLab::class);
        $this->assertSame('cdn-signed-url-rotation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
