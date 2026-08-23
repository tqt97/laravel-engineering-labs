<?php

declare(strict_types=1);

namespace App\Labs\Inventory;

final readonly class StockReservation { public function __construct(public string $id, public int $skuId, public int $qty, public ReservationStatus $status) {} }
