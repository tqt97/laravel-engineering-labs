<?php
namespace App\Labs\Invoice;
final readonly class InvoiceLine { public function __construct(public string $name,public int $unitPrice,public int $qty) {} public function total(): int{return $this->unitPrice*$this->qty;} }
final readonly class IssuedInvoice { public function __construct(public string $number,public array $lines,public int $subtotal,public int $tax,public int $total) {} }
final class InvoiceBuilder { private array $lines=[]; public function add(string $name,int $unitPrice,int $qty): self{$c=clone $this;$c->lines[]=new InvoiceLine($name,$unitPrice,$qty);return $c;} public function issue(string $number,int $taxPercent): IssuedInvoice{$subtotal=array_sum(array_map(fn($l)=>$l->total(),$this->lines));$tax=intdiv($subtotal*$taxPercent,100);return new IssuedInvoice($number,$this->lines,$subtotal,$tax,$subtotal+$tax);} }
