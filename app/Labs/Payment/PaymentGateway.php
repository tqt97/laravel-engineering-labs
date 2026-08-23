<?php

declare(strict_types=1);

namespace App\Labs\Payment;

interface PaymentGateway { public function charge(int $amountMinor): PaymentResult; }

final readonly class PaymentResult { public function __construct(public bool $successful, public string $reference) {} }
