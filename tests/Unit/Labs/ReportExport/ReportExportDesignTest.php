<?php

namespace Tests\Unit\Labs\ReportExport;

use App\Labs\ReportExport\ReportExportDesign;
use PHPUnit\Framework\TestCase;

final class ReportExportDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ReportExportDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('template-method', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
