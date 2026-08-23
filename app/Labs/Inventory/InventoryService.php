<?php

declare(strict_types=1);

namespace App\Labs\Inventory;

final class InventoryService { public function __construct(private InventoryRepository $repo, private ReservableSpecification $spec) {} public function reserve(int $skuId,int $qty): bool { $stock=$this->repo->get($skuId); if(!$this->spec->isSatisfiedBy($stock,$qty)) return false; $stock->available-=$qty; $this->repo->save($stock); return true; } }
