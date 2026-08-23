<?php
namespace Tests\Unit\Labs\PasswordOtp;
use App\Labs\PasswordOtp\OtpChallenge;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $o=OtpChallenge::issue('123456',1000,2); $this->assertFalse($o->verify('000000',900)); $this->assertTrue($o->verify('123456',901)); $this->expectException(\DomainException::class); $o->verify('123456',902); }
}
