<?php

namespace App\Labs\DomainDepth;

final class LogisticsJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-logistics';
    protected string $title = 'Logistics Journey';
    protected string $summary = 'Capacity, route, shipment và POD nối qua trạng thái vận hành.';
    protected string $invariant = 'Không overbook; route versioned; POD immutable.';
    protected array $stages = [
        'Shipment Status Timeline',
        'Delivery Slot Capacity',
        'Proof Of Delivery',
        'Route Stop Sequencing'
    ];
}
