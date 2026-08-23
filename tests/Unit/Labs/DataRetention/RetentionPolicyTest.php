<?php
namespace Tests\Unit\Labs\DataRetention; use App\Labs\DataRetention\RetentionPolicy; use PHPUnit\Framework\TestCase;
final class RetentionPolicyTest extends TestCase { public function test_legal_hold_overrides_retention_date(): void { $now=new \DateTimeImmutable(); self::assertFalse((new RetentionPolicy())->canPurge($now->modify('-1 day'),$now,true)); } }
