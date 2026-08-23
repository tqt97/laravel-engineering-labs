<?php

declare(strict_types=1);

namespace App\Labs\Inventory;

interface InventoryRepository { public function get(int $skuId): Stock; public function save(Stock $stock): void; }
