<?php
declare(strict_types=1);
namespace App\Labs\ModularMonolith\Payments\Infrastructure;
use App\Labs\ModularMonolith\Payments\Contracts\PaymentPort;
final class FakePaymentAdapter implements PaymentPort { public function authorize(string $orderId,int $amountMinor): string { return 'payment-'.$orderId; } }
