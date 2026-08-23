<?php
namespace App\Labs\SubscriptionRenewal;
final class RenewalAttemptPolicy { public function idempotencyKey(int $subscriptionId,string $period): string { return 'renewal:'.$subscriptionId.':'.$period; } public function nextRetry(int $attempt,\DateTimeImmutable $now): ?\DateTimeImmutable { $days=[1=>1,2=>3,3=>7]; return isset($days[$attempt]) ? $now->modify('+'.$days[$attempt].' days') : null; } }
