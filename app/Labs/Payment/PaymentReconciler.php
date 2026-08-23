<?php

declare(strict_types=1);

namespace App\Labs\Payment;

final class PaymentReconciler { public function reconcile(PaymentStatus $local, PaymentStatus $provider): PaymentStatus { return $local === $provider ? $local : $provider; } }
