<?php

declare(strict_types=1);

namespace App\Labs\ExternalApi;

final class RetryPolicy { public function shouldRetry(int $status, int $attempt, int $max=3): bool { return $attempt < $max && ($status===429 || $status>=500); } }
