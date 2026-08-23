<?php

namespace Tests\Unit\Labs\ThirdPartySync;

use App\Labs\ThirdPartySync\ThirdPartySyncDesign;
use PHPUnit\Framework\TestCase;

final class ThirdPartySyncDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ThirdPartySyncDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('anti-corruption-layer', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
