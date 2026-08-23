<?php

declare(strict_types=1);

namespace App\Labs\Inventory;

final class ReservableSpecification { public function isSatisfiedBy(Stock $stock,int $qty): bool { return $qty>0 && $stock->available >= $qty; } }
