<?php

namespace App\Labs\DomainDepth;

final class SocialJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-social';
    protected string $title = 'Social Journey';
    protected string $summary = 'Relationship, reaction, feed và moderation kết hợp write model + projection.';
    protected string $invariant = 'Unique actions; projection rebuildable; fanout idempotent.';
    protected array $stages = [
        'Follow Relationship',
        'Reaction Counter',
        'Content Report Moderation',
        'Social Feed Fanout'
    ];
}
