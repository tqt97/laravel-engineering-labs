<?php
declare(strict_types=1);
namespace App\Labs\HighScale;
final readonly class PartitionRouter { public function __construct(private int $partitions) { if($partitions<1) throw new \InvalidArgumentException('Partitions must be positive'); } public function route(string $key): int { return (int)(sprintf('%u',crc32($key)) % $this->partitions); } }
