<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

final class ProcessedSagaMessage { private array $seen=[]; public function accept(string $id): bool { if(isset($this->seen[$id])) return false; $this->seen[$id]=true; return true; } }
