<?php

namespace Tests\Feature\Domains\Education;

use App\Labs\Domains\Education\GradePublicationLab;
use Tests\TestCase;

final class GradePublicationLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(GradePublicationLab::class);
        $this->assertSame('grade-publication', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
