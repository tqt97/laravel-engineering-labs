<?php
namespace Tests\Unit\Labs\FederatedSearch;
use App\Labs\FederatedSearch\SearchResult;
use App\Labs\FederatedSearch\SearchSource;
use App\Labs\FederatedSearch\CompositeSearch;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $a=new class implements SearchSource { public function search(string $q): array{return [new SearchResult('a','1','A',10)];}}; $b=new class implements SearchSource { public function search(string $q): array{return [new SearchResult('b','2','B',20)];}}; $r=(new CompositeSearch([$a,$b]))->search('x'); $this->assertSame('b',$r[0]->source); }
}
