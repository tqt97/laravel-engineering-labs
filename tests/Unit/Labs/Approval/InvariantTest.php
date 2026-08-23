<?php
declare(strict_types=1);
namespace Tests\Unit\Labs\Approval;
use App\Labs\Approval\{ApprovalRequest,ManagerApprover,DirectorApprover,CfoApprover};
use PHPUnit\Framework\TestCase;
final class InvariantTest extends TestCase { public function test_chain_routes_high_value_request_to_cfo(): void { $m=new ManagerApprover(); $d=new DirectorApprover(); $c=new CfoApprover(); $m->then($d)->then($c); $result=$m->approve(new ApprovalRequest('A-1',20_000_000)); self::assertSame('cfo',$result->decidedBy); } }
