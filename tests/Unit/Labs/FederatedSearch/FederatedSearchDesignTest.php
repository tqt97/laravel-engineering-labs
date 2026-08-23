<?php

namespace Tests\Unit\Labs\FederatedSearch;

use App\Labs\FederatedSearch\FederatedSearchDesign;
use PHPUnit\Framework\TestCase;

final class FederatedSearchDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new FederatedSearchDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('ranking-strategy', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
