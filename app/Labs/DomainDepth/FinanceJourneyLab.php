<?php

namespace App\Labs\DomainDepth;

final class FinanceJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-finance';
    protected string $title = 'Finance Journey';
    protected string $summary = 'Approval, ledger, reconciliation và close phải giải thích được từng biến động.';
    protected string $invariant = 'Money integer; ledger append-only; closed period không mutate.';
    protected array $stages = [
        'Expense Approval',
        'Wallet Ledger',
        'Bank Reconciliation',
        'Monthly Accounting Close'
    ];
}
