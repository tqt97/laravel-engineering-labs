<?php
namespace Tests\Unit\Labs\SchedulerCoordination; use App\Labs\SchedulerCoordination\Lease; use PHPUnit\Framework\TestCase;
final class LeaseTest extends TestCase { public function test_other_worker_cannot_take_live_lease(): void { $now=new \DateTimeImmutable('2026-08-23 10:00:00'); self::assertFalse((new Lease('a',$now->modify('+1 minute')))->canBeTakenBy('b',$now)); } }
