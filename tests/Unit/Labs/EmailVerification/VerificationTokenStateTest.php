<?php
namespace Tests\Unit\Labs\EmailVerification; use App\Labs\EmailVerification\VerificationTokenState; use PHPUnit\Framework\TestCase;
final class VerificationTokenStateTest extends TestCase { public function test_consumed_token_cannot_be_used_again(): void { $now=new \DateTimeImmutable(); self::assertFalse((new VerificationTokenState())->canConsume($now->modify('+1 hour'),$now,$now)); } }
