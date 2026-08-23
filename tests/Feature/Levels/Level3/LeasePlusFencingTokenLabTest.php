<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\LeasePlusFencingTokenLab;
use Tests\TestCase;

final class LeasePlusFencingTokenLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(LeasePlusFencingTokenLab::class);
        $this->assertSame('lease-plus-fencing-token', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
