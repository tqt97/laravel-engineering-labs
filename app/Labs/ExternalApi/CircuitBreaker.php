<?php

declare(strict_types=1);

namespace App\Labs\ExternalApi;

final class CircuitBreaker { public function __construct(private CircuitState $state=CircuitState::CLOSED) {} public function state(): CircuitState { return $this->state; } public function onThresholdExceeded(): void {$this->state=CircuitState::OPEN;} public function probe(): void {$this->state=CircuitState::HALF_OPEN;} public function success(): void {$this->state=CircuitState::CLOSED;} }
