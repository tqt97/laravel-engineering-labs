<?php

namespace Tests\Feature\Domains\Blog;

use App\Labs\Domains\Blog\CommentThreadingLab;
use Tests\TestCase;

final class CommentThreadingLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(CommentThreadingLab::class);
        $this->assertSame('comment-threading', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
