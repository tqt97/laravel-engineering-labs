<?php
declare(strict_types=1);
namespace App\Labs\Approval;
final class ApprovalStateMachine { public function move(ApprovalStatus $from, ApprovalStatus $to): ApprovalStatus { $ok=match($from){ ApprovalStatus::PENDING=>[ApprovalStatus::APPROVED,ApprovalStatus::REJECTED,ApprovalStatus::ESCALATED], ApprovalStatus::ESCALATED=>[ApprovalStatus::APPROVED,ApprovalStatus::REJECTED], default=>[]}; if(!in_array($to,$ok,true)) throw new \DomainException('Invalid approval transition'); return $to; } }
