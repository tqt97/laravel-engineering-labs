<?php

declare(strict_types=1);

namespace App\Labs\Cache;

final class CacheKey { public static function product(int $id): string { return 'product:'.$id; } }
