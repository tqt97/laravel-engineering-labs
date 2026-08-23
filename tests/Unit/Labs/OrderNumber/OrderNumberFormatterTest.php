<?php
namespace Tests\Unit\Labs\OrderNumber; use App\Labs\OrderNumber\OrderNumberFormatter; use PHPUnit\Framework\TestCase;
final class OrderNumberFormatterTest extends TestCase { public function test_format_does_not_replace_atomic_sequence(): void { self::assertSame('WEB-202608-00000042',(new OrderNumberFormatter())->format('web',42,new \DateTimeImmutable('2026-08-23'))); } }
