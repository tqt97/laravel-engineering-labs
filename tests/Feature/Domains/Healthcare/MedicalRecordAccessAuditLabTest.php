<?php

namespace Tests\Feature\Domains\Healthcare;

use App\Labs\Domains\Healthcare\MedicalRecordAccessAuditLab;
use Tests\TestCase;

final class MedicalRecordAccessAuditLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(MedicalRecordAccessAuditLab::class);
        $this->assertSame('medical-record-access-audit', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
