<?php
namespace App\Labs\ShippingFee;
final readonly class Shipment { public function __construct(public int $weightGram,public bool $fragile=false) {} }
final readonly class Quote { public function __construct(public string $provider,public int $fee,public int $etaDays) {} }
interface ShippingCalculator { public function provider(): string; public function quote(Shipment $s): Quote; }
final class GhnCalculator implements ShippingCalculator { public function provider(): string{return 'ghn';} public function quote(Shipment $s): Quote{return new Quote('ghn',20000+intdiv($s->weightGram,1000)*5000,2);} }
final class GhtkCalculator implements ShippingCalculator { public function provider(): string{return 'ghtk';} public function quote(Shipment $s): Quote{return new Quote('ghtk',18000+intdiv($s->weightGram,1000)*6000,3);} }
final class CheapestAllowedPolicy { public function choose(Shipment $s,array $calculators): Quote { $quotes=[]; foreach($calculators as $c){ if($s->fragile && $c->provider()==='ghtk') continue; $quotes[]=$c->quote($s);} usort($quotes,fn($a,$b)=>$a->fee<=>$b->fee); if(!$quotes) throw new \DomainException('no_provider'); return $quotes[0]; } }
