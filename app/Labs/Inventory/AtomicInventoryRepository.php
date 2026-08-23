<?php

declare(strict_types=1);

namespace App\Labs\Inventory;

final class AtomicInventoryRepository implements InventoryRepository { private array $rows=[]; public function get(int $skuId): Stock { return $this->rows[$skuId] ??= new Stock($skuId,0); } public function save(Stock $stock): void { $stock->version++; $this->rows[$stock->skuId]=$stock; } }
