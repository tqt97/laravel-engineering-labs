<?php

namespace Tests\Feature\Levels\Level1;

use App\Labs\Level1\DownloadOneTimeTokenLab;
use Tests\TestCase;

final class DownloadOneTimeTokenLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(DownloadOneTimeTokenLab::class);
        $this->assertSame('download-one-time-token', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
