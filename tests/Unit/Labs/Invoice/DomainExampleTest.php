<?php
namespace Tests\Unit\Labs\Invoice;
use App\Labs\Invoice\InvoiceLine;
use App\Labs\Invoice\IssuedInvoice;
use App\Labs\Invoice\InvoiceBuilder;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $i=(new InvoiceBuilder())->add('A',1000,2)->issue('INV-1',10); $this->assertSame(2000,$i->subtotal); $this->assertSame(2200,$i->total); }
}
