<?php
declare(strict_types=1);
namespace App\Labs\Approval;
final class DirectorApprover extends Approver { protected function canApprove(ApprovalRequest $request): bool { return $request->amountMinor <= 10000000; } protected function role(): string { return 'director'; } }
