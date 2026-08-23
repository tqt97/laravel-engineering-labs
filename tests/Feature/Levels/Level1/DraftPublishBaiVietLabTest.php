<?php

namespace Tests\Feature\Levels\Level1;

use App\Labs\Level1\DraftPublishBaiVietLab;
use Tests\TestCase;

final class DraftPublishBaiVietLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(DraftPublishBaiVietLab::class);
        $this->assertSame('draft-publish-bai-viet', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
