<?php

declare(strict_types=1);

namespace App\Labs\Cache;

final class CachedProductRepository implements ProductRepository { private array $cache=[]; public function __construct(private ProductRepository $inner) {} public function find(int $id): ?array { return $this->cache[$id] ??= $this->inner->find($id); } }
