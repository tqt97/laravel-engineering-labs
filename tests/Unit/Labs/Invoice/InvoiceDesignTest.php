<?php

namespace Tests\Unit\Labs\Invoice;

use App\Labs\Invoice\InvoiceDesign;
use PHPUnit\Framework\TestCase;

final class InvoiceDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new InvoiceDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('calculation-strategy', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
