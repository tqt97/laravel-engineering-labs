<?php

namespace Tests\Feature\Levels\Level4;

use App\Labs\Level4\BffChoWebMobileLab;
use Tests\TestCase;

final class BffChoWebMobileLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(BffChoWebMobileLab::class);
        $this->assertSame('bff-cho-web-mobile', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
