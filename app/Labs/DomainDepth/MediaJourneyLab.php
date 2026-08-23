<?php

namespace App\Labs\DomainDepth;

final class MediaJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-media';
    protected string $title = 'Media Journey';
    protected string $summary = 'Entitlement, processing, playback và live session có async/lease pressure.';
    protected string $invariant = 'Artifact idempotent; progress monotonic; lease dùng fencing.';
    protected array $stages = [
        'Media Entitlement',
        'Playback Progress',
        'Video Processing Pipeline',
        'Live Stream Session'
    ];
}
