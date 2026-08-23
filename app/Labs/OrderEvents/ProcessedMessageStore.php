<?php

declare(strict_types=1);

namespace App\Labs\OrderEvents;

final class ProcessedMessageStore { private array $ids=[]; public function first(string $id): bool { if(isset($this->ids[$id])) return false; $this->ids[$id]=true; return true; } }
