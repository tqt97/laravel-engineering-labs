<?php
declare(strict_types=1);
namespace App\Labs\ImportPipeline;
final class ImportCheckpoint { public function __construct(public string $importId, public int $lastCommittedOffset=-1) {} public function commit(int $offset): void { if($offset < $this->lastCommittedOffset) throw new \DomainException('Checkpoint cannot move backwards'); $this->lastCommittedOffset=$offset; } public function resumeFrom(): int { return $this->lastCommittedOffset+1; } }
