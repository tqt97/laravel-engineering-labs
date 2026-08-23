<?php

namespace App\Labs\Domains\Finance;

use App\Labs\Support\AbstractRoadmapLab;

final class ExpenseApprovalLab extends AbstractRoadmapLab
{
    protected string $key = 'expense-approval';
    protected string $title = "Expense Approval";
    protected string $category = 'Domain · Finance · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "Chi ph\u00ed theo h\u1ea1n m\u1ee9c c\u1ea7n c\u1ea5p duy\u1ec7t kh\u00e1c nhau";
    protected string $problem = "Chi ph\u00ed theo h\u1ea1n m\u1ee9c c\u1ea7n c\u1ea5p duy\u1ec7t kh\u00e1c nhau";
    protected string $invariant = "Kh\u00f4ng reimburse tr\u01b0\u1edbc khi \u0111\u1ee7 approval theo policy snapshot";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Kh\u00f4ng reimburse tr\u01b0\u1edbc khi \u0111\u1ee7 approval theo policy snapshot";
    protected string $safeMechanism = "Baseline c\u1ed1 t\u00ecnh gi\u1eef implementation tr\u1ef1c ti\u1ebfp \u0111\u1ec3 quan s\u00e1t failure pressure.";
}
