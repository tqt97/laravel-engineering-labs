<?php
declare(strict_types=1);
namespace App\Labs\Approval;
final class CfoApprover extends Approver { protected function canApprove(ApprovalRequest $request): bool { return $request->amountMinor <= 4611686018427387904; } protected function role(): string { return 'cfo'; } }
