<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\GdprEraseVsLegalHoldLab;
use Tests\TestCase;

final class GdprEraseVsLegalHoldLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(GdprEraseVsLegalHoldLab::class);
        $this->assertSame('gdpr-erase-vs-legal-hold', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
