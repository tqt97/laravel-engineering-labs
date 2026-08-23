<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

final class CreateShipmentStep implements SagaStep { public function execute(array &$c): void {$c['shipment']='created';} public function compensate(array &$c): void {$c['shipment']='cancelled';} }
