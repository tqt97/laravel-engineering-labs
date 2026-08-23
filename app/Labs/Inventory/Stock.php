<?php

declare(strict_types=1);

namespace App\Labs\Inventory;

final class Stock { public function __construct(public int $skuId, public int $available, public int $version=0) {} }
