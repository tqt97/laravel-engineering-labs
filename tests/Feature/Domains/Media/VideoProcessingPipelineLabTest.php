<?php

namespace Tests\Feature\Domains\Media;

use App\Labs\Domains\Media\VideoProcessingPipelineLab;
use Tests\TestCase;

final class VideoProcessingPipelineLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(VideoProcessingPipelineLab::class);
        $this->assertSame('video-processing-pipeline', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
