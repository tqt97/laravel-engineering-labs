<?php

namespace App\Labs\DomainDepth;

final class MarketplaceJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-marketplace';
    protected string $title = 'Marketplace Journey';
    protected string $summary = 'Listing, commission, escrow và payout là chuỗi money/state nhạy cảm.';
    protected string $invariant = 'Fee snapshot immutable; escrow/payout không double spend.';
    protected array $stages = [
        'Seller Product Approval',
        'Marketplace Commission',
        'Escrow Release',
        'Seller Payout Batch'
    ];
}
