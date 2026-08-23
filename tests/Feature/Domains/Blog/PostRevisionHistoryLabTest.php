<?php

namespace Tests\Feature\Domains\Blog;

use App\Labs\Domains\Blog\PostRevisionHistoryLab;
use Tests\TestCase;

final class PostRevisionHistoryLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(PostRevisionHistoryLab::class);
        $this->assertSame('post-revision-history', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
