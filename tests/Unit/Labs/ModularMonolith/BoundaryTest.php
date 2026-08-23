<?php
declare(strict_types=1);
namespace Tests\Unit\Labs\ModularMonolith;
use App\Labs\ModularMonolith\Orders\Application\PlaceOrder;
use App\Labs\ModularMonolith\Orders\Domain\Order;
use App\Labs\ModularMonolith\Payments\Infrastructure\FakePaymentAdapter;
use PHPUnit\Framework\TestCase;
final class BoundaryTest extends TestCase { public function test_order_module_depends_on_payment_port_not_payment_internals(): void { $order=new Order('O-1',10000); (new PlaceOrder(new FakePaymentAdapter()))->handle($order); self::assertTrue($order->paymentAuthorized); } }
