<?php

namespace App\Labs\DomainDepth;

final class BlogJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-blog';
    protected string $title = 'Blog CMS Journey';
    protected string $summary = 'Revision, moderation và publish phải giữ audit và state transition.';
    protected string $invariant = 'Published content trỏ revision hợp lệ; scheduler/moderation idempotent.';
    protected array $stages = [
        'Post Revision History',
        'Comment Threading',
        'Scheduled Publishing',
        'Content Moderation Queue'
    ];
}
