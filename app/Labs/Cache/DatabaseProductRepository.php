<?php

declare(strict_types=1);

namespace App\Labs\Cache;

final class DatabaseProductRepository implements ProductRepository { public function __construct(private array $rows=[]) {} public function find(int $id): ?array { return $this->rows[$id] ?? null; } }
