<?php
namespace App\Labs\DataRetention;
final class RetentionPolicy { public function canPurge(\DateTimeImmutable $retainUntil,\DateTimeImmutable $now,bool $legalHold): bool { return !$legalHold && $retainUntil <= $now; } }
