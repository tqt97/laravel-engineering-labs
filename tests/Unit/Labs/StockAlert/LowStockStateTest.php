<?php
namespace Tests\Unit\Labs\StockAlert; use App\Labs\StockAlert\LowStockState; use PHPUnit\Framework\TestCase;
final class LowStockStateTest extends TestCase { public function test_alert_only_on_threshold_crossing(): void { $s=new LowStockState(); self::assertTrue($s->transition(2,5,false)['send_alert']); self::assertFalse($s->transition(1,5,true)['send_alert']); } }
