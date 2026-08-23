<?php
namespace App\Labs\ShoppingCart;
enum CartState:string { case OPEN='open'; case CHECKED_OUT='checked_out'; }
final class Cart { private array $lines=[]; public function __construct(private CartState $state=CartState::OPEN) {} public function add(string $sku,int $unitPrice,int $qty): void { if($this->state!==CartState::OPEN) throw new \DomainException('cart_locked'); if($unitPrice<0||$qty<1) throw new \InvalidArgumentException(); $this->lines[]=['sku'=>$sku,'unit'=>$unitPrice,'qty'=>$qty]; } public function subtotal(): int { return array_sum(array_map(fn($l)=>$l['unit']*$l['qty'],$this->lines)); } public function checkout(): int { $this->state=CartState::CHECKED_OUT; return $this->subtotal(); } }
