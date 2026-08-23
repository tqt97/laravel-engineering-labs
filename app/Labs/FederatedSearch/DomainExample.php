<?php
namespace App\Labs\FederatedSearch;
final readonly class SearchResult { public function __construct(public string $source,public string $id,public string $title,public int $score) {} }
interface SearchSource { public function search(string $q): array; }
final class CompositeSearch { public function __construct(private array $sources) {} public function search(string $q): array { $all=[];foreach($this->sources as $s)$all=[...$all,...$s->search($q)]; usort($all,fn($a,$b)=>$b->score<=>$a->score); return $all; } }
