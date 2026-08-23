<?php
namespace Tests\Unit\Labs\Pagination; use App\Labs\Pagination\StableCursor; use PHPUnit\Framework\TestCase;
final class StableCursorTest extends TestCase { public function test_cursor_contains_unique_tie_breaker(): void { $c=new StableCursor('2026-08-23T10:00:00+00:00',42); $d=StableCursor::decode($c->encode()); self::assertSame(42,$d->id); self::assertSame($c->publishedAt,$d->publishedAt); } }
