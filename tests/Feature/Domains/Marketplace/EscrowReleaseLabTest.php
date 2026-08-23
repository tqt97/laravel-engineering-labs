<?php

namespace Tests\Feature\Domains\Marketplace;

use App\Labs\Domains\Marketplace\EscrowReleaseLab;
use Tests\TestCase;

final class EscrowReleaseLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(EscrowReleaseLab::class);
        $this->assertSame('escrow-release', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
