<?php

namespace Tests\Feature\Domains\Healthcare;

use App\Labs\Domains\Healthcare\PatientConsentLab;
use Tests\TestCase;

final class PatientConsentLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(PatientConsentLab::class);
        $this->assertSame('patient-consent', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
