<?php

declare(strict_types=1);

namespace App\Labs\OrderEvents;

final readonly class OrderPlaced { public function __construct(public string $orderId) {} }
