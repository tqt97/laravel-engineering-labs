<?php
declare(strict_types=1);
namespace App\Labs\Approval;
final class ManagerApprover extends Approver { protected function canApprove(ApprovalRequest $request): bool { return $request->amountMinor <= 1000000; } protected function role(): string { return 'manager'; } }
