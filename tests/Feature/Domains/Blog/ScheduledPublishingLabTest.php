<?php

namespace Tests\Feature\Domains\Blog;

use App\Labs\Domains\Blog\ScheduledPublishingLab;
use Tests\TestCase;

final class ScheduledPublishingLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ScheduledPublishingLab::class);
        $this->assertSame('scheduled-publishing', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
