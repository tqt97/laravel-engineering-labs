<?php

namespace Tests\Feature\Domains\Blog;

use App\Labs\Domains\Blog\ContentModerationQueueLab;
use Tests\TestCase;

final class ContentModerationQueueLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ContentModerationQueueLab::class);
        $this->assertSame('content-moderation-queue', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
