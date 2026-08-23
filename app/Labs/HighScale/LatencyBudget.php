<?php
declare(strict_types=1);
namespace App\Labs\HighScale;
final readonly class LatencyBudget { public function __construct(public int $p95Ms, public int $p99Ms) { if($p95Ms<=0 || $p99Ms<$p95Ms) throw new \InvalidArgumentException('Invalid latency budget'); } public function breached(int $observedP95,int $observedP99): bool { return $observedP95>$this->p95Ms || $observedP99>$this->p99Ms; } }
