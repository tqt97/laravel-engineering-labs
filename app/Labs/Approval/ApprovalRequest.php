<?php
declare(strict_types=1);
namespace App\Labs\Approval;
final class ApprovalRequest { public function __construct(public string $id, public int $amountMinor, public ApprovalStatus $status=ApprovalStatus::PENDING) {} }
