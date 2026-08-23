<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\ExportJobPlusSignedLinkLab;
use Tests\TestCase;

final class ExportJobPlusSignedLinkLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(ExportJobPlusSignedLinkLab::class);
        $this->assertSame('export-job-plus-signed-link', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
