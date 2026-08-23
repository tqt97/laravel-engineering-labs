<?php
namespace Tests\Unit\Labs\ThirdPartySync;
use App\Labs\ThirdPartySync\CustomerProfile;
use App\Labs\ThirdPartySync\VendorClient;
use App\Labs\ThirdPartySync\VendorCustomerMapper;
use App\Labs\ThirdPartySync\CustomerSyncGateway;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $m=new VendorCustomerMapper(); $c=$m->map(['customer_code'=>7,'display_name'=>' A ','state'=>'A']); $this->assertSame('active',$c->status); $this->assertSame('A',$c->name); }
}
