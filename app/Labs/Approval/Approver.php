<?php
declare(strict_types=1);
namespace App\Labs\Approval;
abstract class Approver {
 private ?Approver $next=null;
 final public function then(Approver $next): Approver { $this->next=$next; return $next; }
 final public function approve(ApprovalRequest $request): ApprovalDecision {
  if($this->canApprove($request)) return new ApprovalDecision($request->id,$this->role(),true);
  if($this->next) return $this->next->approve($request);
  return new ApprovalDecision($request->id,$this->role(),false,'approval_limit_exceeded');
 }
 abstract protected function canApprove(ApprovalRequest $request): bool;
 abstract protected function role(): string;
}
