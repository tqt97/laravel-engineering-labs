<?php

declare(strict_types=1);

namespace App\Labs\Payment;

enum PaymentStatus: string { case CREATED='created'; case PENDING='pending'; case AUTHORIZED='authorized'; case CAPTURED='captured'; case FAILED='failed'; case REFUNDED='refunded'; }

final class PaymentStateMachine { public function canTransition(PaymentStatus $from, PaymentStatus $to): bool { return in_array($to, match($from) { PaymentStatus::CREATED => [PaymentStatus::PENDING], PaymentStatus::PENDING => [PaymentStatus::AUTHORIZED, PaymentStatus::FAILED], PaymentStatus::AUTHORIZED => [PaymentStatus::CAPTURED, PaymentStatus::FAILED], PaymentStatus::CAPTURED => [PaymentStatus::REFUNDED], default => [], }, true); } }
