<?php

declare(strict_types=1);

namespace App\Labs\Payment;

final class VNPayGateway implements PaymentGateway { public function charge(int $amountMinor): PaymentResult { return new PaymentResult(true, 'vnpay-demo-'.$amountMinor); } }
