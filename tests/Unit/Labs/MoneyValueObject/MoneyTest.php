<?php
namespace Tests\Unit\Labs\MoneyValueObject;
use App\Labs\MoneyValueObject\Money; use PHPUnit\Framework\TestCase;
final class MoneyTest extends TestCase { public function test_currency_is_an_invariant(): void { $this->expectException(\DomainException::class); (new Money(100,'USD'))->add(new Money(100,'VND')); } public function test_rounding_is_deterministic(): void { self::assertSame(333,(new Money(1000,'VND'))->percentage(3333)->minor); } }
