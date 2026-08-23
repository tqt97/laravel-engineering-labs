<?php
declare(strict_types=1);
namespace App\Labs\ModularMonolith\Orders\Application;
use App\Labs\ModularMonolith\Orders\Domain\Order;
use App\Labs\ModularMonolith\Payments\Contracts\PaymentPort;
final class PlaceOrder { public function __construct(private PaymentPort $payments) {} public function handle(Order $order): string { $reference=$this->payments->authorize($order->id,$order->totalMinor); $order->markPaymentAuthorized(); return $reference; } }
