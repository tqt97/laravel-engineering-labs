<?php

declare(strict_types=1);

namespace App\Labs\Payment;

final class MoMoGateway implements PaymentGateway { public function charge(int $amountMinor): PaymentResult { return new PaymentResult(true, 'momo-demo-'.$amountMinor); } }
