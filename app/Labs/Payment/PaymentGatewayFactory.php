<?php

declare(strict_types=1);

namespace App\Labs\Payment;

final class PaymentGatewayFactory { public function make(string $provider): PaymentGateway { return match ($provider) { 'vnpay' => new VNPayGateway(), 'momo' => new MoMoGateway(), default => throw new \InvalidArgumentException('Unsupported provider'), }; } }
