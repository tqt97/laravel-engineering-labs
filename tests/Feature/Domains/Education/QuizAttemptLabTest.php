<?php

namespace Tests\Feature\Domains\Education;

use App\Labs\Domains\Education\QuizAttemptLab;
use Tests\TestCase;

final class QuizAttemptLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(QuizAttemptLab::class);
        $this->assertSame('quiz-attempt', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
