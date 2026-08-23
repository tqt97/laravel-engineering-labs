<?php

namespace Tests\Feature\Intermediate;

use App\Labs\Intermediate\ResumableUploadLab;
use Tests\TestCase;

final class ResumableUploadLabTest extends TestCase
{
    public function test_lab_returns_structured_evidence(): void
    {
        $result = $this->app->make(ResumableUploadLab::class)->run([]);
        $this->assertNotSame('baseline', $result['outcome']);
        $this->assertArrayHasKey('metrics', $result);
        $this->assertArrayHasKey('evidence', $result);
    }
}
