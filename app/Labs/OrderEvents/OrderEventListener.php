<?php

declare(strict_types=1);

namespace App\Labs\OrderEvents;

final class OrderEventListener { public array $handled=[]; public function handle(OrderPlaced $event): void { $this->handled[]=$event->orderId; } }
