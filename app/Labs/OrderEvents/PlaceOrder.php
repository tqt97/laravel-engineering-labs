<?php

declare(strict_types=1);

namespace App\Labs\OrderEvents;

final class PlaceOrder { public function handle(string $orderId): OrderPlaced { return new OrderPlaced($orderId); } }
