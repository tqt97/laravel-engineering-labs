<?php
declare(strict_types=1);
namespace App\Labs\HighScale;
final readonly class BottleneckEvidence { public function __construct(public float $cpu, public float $dbUtilization, public int $queueDepth, public int $p95Ms) {} public function primaryPressure(): string { if($this->dbUtilization>=0.8) return 'database'; if($this->cpu>=0.8) return 'application_cpu'; if($this->queueDepth>1000) return 'queue_backlog'; return 'unknown'; } }
