<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

final class SagaProcessManager { public function __construct(public string $correlationId, public SagaState $state=SagaState::STARTED) {} public function advance(SagaState $state): void {$this->state=$state;} }
