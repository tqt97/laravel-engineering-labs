<?php

namespace App\Labs\DomainDepth;

final class SportsbookJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-sportsbook';
    protected string $title = 'Sportsbook Journey';
    protected string $summary = 'Odds, acceptance, settlement và live feed phải giữ snapshot/ledger ordering.';
    protected string $invariant = 'Accepted odds immutable; settlement append-only; correction dùng compensation.';
    protected array $stages = [
        'Bet Slip Validation',
        'Odds Snapshot',
        'Settlement Ledger',
        'Live Event Feed Ordering'
    ];
}
