<?php
declare(strict_types=1);
namespace App\Labs\ModularMonolith\Payments\Contracts;
interface PaymentPort { public function authorize(string $orderId, int $amountMinor): string; }
