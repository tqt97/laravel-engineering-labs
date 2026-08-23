<?php
namespace App\Labs\NotificationDigest;
final readonly class DigestWindow { public function __construct(public int $userId,public string $policy,public \DateTimeImmutable $start,public \DateTimeImmutable $end) { if ($end <= $start) throw new \InvalidArgumentException('Invalid window.'); } public function idempotencyKey(): string { return hash('sha256',$this->userId.'|'.$this->policy.'|'.$this->start->format(DATE_ATOM).'|'.$this->end->format(DATE_ATOM)); } }
