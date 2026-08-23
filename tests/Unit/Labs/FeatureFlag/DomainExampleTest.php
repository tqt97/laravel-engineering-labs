<?php
namespace Tests\Unit\Labs\FeatureFlag;
use App\Labs\FeatureFlag\FlagContext;
use App\Labs\FeatureFlag\FlagDecision;
use App\Labs\FeatureFlag\PercentageRollout;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $p=new PercentageRollout(); $a=$p->decide(new FlagContext('new-ui','42',50)); $b=$p->decide(new FlagContext('new-ui','42',50)); $this->assertSame($a->enabled,$b->enabled); $this->assertSame($a->reason,$b->reason); }
}
