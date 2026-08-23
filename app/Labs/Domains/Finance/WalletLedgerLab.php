<?php

namespace App\Labs\Domains\Finance;

use App\Labs\Support\AbstractRoadmapLab;

final class WalletLedgerLab extends AbstractRoadmapLab
{
    protected string $key = 'wallet-ledger';
    protected string $title = "Wallet Ledger";
    protected string $category = 'Domain · Finance · Level 2';
    protected string $level = 'Domain Level 2';
    protected string $summary = "V\u00ed ti\u1ec1n c\u00f3 credit/debit/refund \u0111\u1ed3ng th\u1eddi";
    protected string $problem = "V\u00ed ti\u1ec1n c\u00f3 credit/debit/refund \u0111\u1ed3ng th\u1eddi";
    protected string $invariant = "Balance suy ra t\u1eeb append-only ledger; entry idempotent";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Balance suy ra t\u1eeb append-only ledger; entry idempotent";
    protected string $safeMechanism = "double-entry-like ledger + idempotency key";
}
