<?php

declare(strict_types=1);

namespace App\Labs\Cache;

interface ProductRepository { public function find(int $id): ?array; }
