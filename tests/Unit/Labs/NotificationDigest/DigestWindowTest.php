<?php
namespace Tests\Unit\Labs\NotificationDigest; use App\Labs\NotificationDigest\DigestWindow; use PHPUnit\Framework\TestCase;
final class DigestWindowTest extends TestCase { public function test_same_window_has_same_idempotency_key(): void { $s=new \DateTimeImmutable('2026-08-23 00:00:00'); $a=new DigestWindow(1,'daily',$s,$s->modify('+1 day')); $b=new DigestWindow(1,'daily',$s,$s->modify('+1 day')); self::assertSame($a->idempotencyKey(),$b->idempotencyKey()); } }
