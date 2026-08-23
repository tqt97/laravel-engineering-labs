<?php

namespace Tests\Unit\Labs\LargeExport;

use App\Labs\LargeExport\LargeExportDesign;
use PHPUnit\Framework\TestCase;

final class LargeExportDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new LargeExportDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('queued-parts', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
