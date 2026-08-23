<?php

namespace Tests\Unit\Labs\DocumentAccess;

use App\Labs\DocumentAccess\DocumentAccessDesign;
use PHPUnit\Framework\TestCase;

final class DocumentAccessDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new DocumentAccessDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('decision-chain', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
