<?php
declare(strict_types=1);
namespace App\Labs\HighScale;
final class BulkheadPolicy { public function __construct(private int $limit, private int $inFlight=0) {} public function tryEnter(): bool { if($this->inFlight >= $this->limit) return false; $this->inFlight++; return true; } public function leave(): void { $this->inFlight=max(0,$this->inFlight-1); } }
