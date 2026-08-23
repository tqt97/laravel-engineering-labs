<?php
namespace Tests\Unit\Labs\DocumentAccess;
use App\Labs\DocumentAccess\AccessContext;
use App\Labs\DocumentAccess\AccessDecision;
use App\Labs\DocumentAccess\AccessRule;
use App\Labs\DocumentAccess\RestrictedClassificationRule;
use App\Labs\DocumentAccess\OwnerOrTeamRule;
use App\Labs\DocumentAccess\DocumentAccessPolicy;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $p=new DocumentAccessPolicy([new RestrictedClassificationRule(),new OwnerOrTeamRule()]); $d=$p->decide(new AccessContext(2,1,true,'restricted')); $this->assertFalse($d->allowed); $this->assertSame('restricted_owner_only',$d->reason); }
}
