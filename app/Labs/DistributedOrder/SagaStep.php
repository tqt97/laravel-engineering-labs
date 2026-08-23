<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

interface SagaStep { public function execute(array &$context): void; public function compensate(array &$context): void; }
