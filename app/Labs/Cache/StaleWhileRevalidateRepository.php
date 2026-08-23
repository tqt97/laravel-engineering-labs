<?php

declare(strict_types=1);

namespace App\Labs\Cache;

final class StaleWhileRevalidateRepository implements ProductRepository { public function __construct(private ProductRepository $fresh, private array $stale=[]) {} public function find(int $id): ?array { return $this->stale[$id] ?? $this->fresh->find($id); } }
