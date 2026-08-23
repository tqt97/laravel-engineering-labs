<?php

declare(strict_types=1);

namespace App\Labs\Payment;

final class PaymentService { public function __construct(private PaymentGateway $gateway) {} public function pay(int $amountMinor): PaymentResult { return $this->gateway->charge($amountMinor); } }
