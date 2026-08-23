<?php

namespace App\Labs\DomainDepth;

final class RealtimeJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-realtime';
    protected string $title = 'Realtime Journey';
    protected string $summary = 'Ephemeral presence và durable message/edit state có consistency khác nhau.';
    protected string $invariant = 'Message dedupe + monotonic ordering; edit không ghi đè version mới.';
    protected array $stages = [
        'Realtime Presence Room',
        'Typing Indicator',
        'Chat Message Delivery',
        'Collaborative Edit Conflict'
    ];
}
