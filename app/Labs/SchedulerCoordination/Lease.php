<?php
namespace App\Labs\SchedulerCoordination;
final readonly class Lease { public function __construct(public string $owner, public \DateTimeImmutable $expiresAt) {} public function canBeTakenBy(string $owner, \DateTimeImmutable $now): bool { return $owner===$this->owner || $now >= $this->expiresAt; } }
