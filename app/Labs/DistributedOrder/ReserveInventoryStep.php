<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

final class ReserveInventoryStep implements SagaStep { public function execute(array &$c): void {$c['inventory']='reserved';} public function compensate(array &$c): void {$c['inventory']='released';} }
