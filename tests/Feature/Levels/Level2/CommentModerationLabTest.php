<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\CommentModerationLab;
use Tests\TestCase;

final class CommentModerationLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(CommentModerationLab::class);
        $this->assertSame('comment-moderation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
