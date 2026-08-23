<?php
namespace Tests\Unit\Labs\SubscriptionRenewal; use App\Labs\SubscriptionRenewal\RenewalAttemptPolicy; use PHPUnit\Framework\TestCase;
final class RenewalAttemptPolicyTest extends TestCase { public function test_period_key_is_idempotent(): void { self::assertSame('renewal:7:2026-08',(new RenewalAttemptPolicy())->idempotencyKey(7,'2026-08')); } }
