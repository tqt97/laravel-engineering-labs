<?php
declare(strict_types=1);
namespace App\Labs\Approval;
final readonly class EscalationPolicy { public function __construct(private int $slaSeconds=86400) {} public function shouldEscalate(\DateTimeImmutable $submittedAt, \DateTimeImmutable $now): bool { return ($now->getTimestamp()-$submittedAt->getTimestamp()) >= $this->slaSeconds; } }
