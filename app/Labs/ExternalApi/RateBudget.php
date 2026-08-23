<?php

declare(strict_types=1);

namespace App\Labs\ExternalApi;

final class RateBudget { public function __construct(private int $remaining) {} public function consume(): bool { if($this->remaining<=0) return false; $this->remaining--; return true; } }
