<?php
declare(strict_types=1);
namespace App\Labs\HighScale;
final readonly class BackpressurePolicy { public function __construct(private int $maxQueueDepth) {} public function shouldShed(int $queueDepth): bool { return $queueDepth >= $this->maxQueueDepth; } }
