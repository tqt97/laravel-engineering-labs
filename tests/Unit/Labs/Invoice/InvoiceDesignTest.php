<?php

namespace Tests\Unit\Labs\Invoice;

use App\Labs\Invoice\InvoiceDesign;
use PHPUnit\Framework\TestCase;

final class InvoiceDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new InvoiceDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('issued-snapshot', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
