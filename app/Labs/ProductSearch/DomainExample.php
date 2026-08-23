<?php
namespace App\Labs\ProductSearch;
interface ProductSpecification { public function matches(array $product): bool; }
final readonly class PriceRangeSpec implements ProductSpecification { public function __construct(private int $min,private int $max) {} public function matches(array $p): bool { return $p['price'] >= $this->min && $p['price'] <= $this->max; } }
final readonly class StatusSpec implements ProductSpecification { public function __construct(private string $status) {} public function matches(array $p): bool { return $p['status']===$this->status; } }
final class ProductSearchBuilder { private array $specs=[]; public function where(ProductSpecification $s): self { $clone=clone $this; $clone->specs[]=$s; return $clone; } public function filter(array $products): array { return array_values(array_filter($products,fn($p)=>array_reduce($this->specs,fn($ok,$s)=>$ok&&$s->matches($p),true))); } public function cursor(array $products,int $afterId,int $limit): array { return array_slice(array_values(array_filter($this->filter($products),fn($p)=>$p['id']>$afterId)),0,$limit); } }
