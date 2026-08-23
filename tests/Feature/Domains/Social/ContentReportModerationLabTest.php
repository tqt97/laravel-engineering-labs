<?php

namespace Tests\Feature\Domains\Social;

use App\Labs\Domains\Social\ContentReportModerationLab;
use Tests\TestCase;

final class ContentReportModerationLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ContentReportModerationLab::class);
        $this->assertSame('content-report-moderation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
