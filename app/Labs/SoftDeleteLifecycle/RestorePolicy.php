<?php
namespace App\Labs\SoftDeleteLifecycle;
final class RestorePolicy { public function assertCanRestore(bool $activeSlugExists, bool $legalHold): void { if ($legalHold) throw new \DomainException('Record is under legal hold.'); if ($activeSlugExists) throw new \DomainException('Active slug conflict.'); } public function canPurge(\DateTimeImmutable $deletedAt, \DateTimeImmutable $now, int $days, bool $legalHold): bool { return !$legalHold && $deletedAt->modify("+$days days") <= $now; } }
