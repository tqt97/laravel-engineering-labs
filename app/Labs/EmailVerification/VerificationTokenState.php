<?php
namespace App\Labs\EmailVerification;
final class VerificationTokenState { public function canConsume(\DateTimeImmutable $expiresAt,?\DateTimeImmutable $consumedAt,\DateTimeImmutable $now): bool { return $consumedAt===null && $now < $expiresAt; } public function canResend(?\DateTimeImmutable $lastSentAt,\DateTimeImmutable $now,int $cooldownSeconds=60): bool { return $lastSentAt===null || $lastSentAt->modify("+$cooldownSeconds seconds") <= $now; } }
