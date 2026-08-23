<?php

namespace Tests\Feature\Domains\Education;

use App\Labs\Domains\Education\AssignmentDeadlineLab;
use Tests\TestCase;

final class AssignmentDeadlineLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(AssignmentDeadlineLab::class);
        $this->assertSame('assignment-deadline', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
