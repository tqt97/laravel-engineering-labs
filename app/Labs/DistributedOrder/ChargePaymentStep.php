<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

final class ChargePaymentStep implements SagaStep { public function execute(array &$c): void {$c['payment']='captured';} public function compensate(array &$c): void {$c['payment']='refunded';} }
