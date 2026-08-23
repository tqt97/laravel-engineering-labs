<?php

namespace App\Labs\Level4;

use App\Labs\Support\AbstractRoadmapLab;

final class EventDrivenReservationLab extends AbstractRoadmapLab
{
    protected string $key = 'event-driven-reservation';
    protected string $title = "Event-driven reservation";
    protected string $category = "Level 4 · Architecture";
    protected string $level = 'Level 4';
    protected string $summary = "order/inventory tách boundary";
    protected string $problem = "order/inventory tách boundary";
    protected string $invariant = "Invariant: events, idempotent consumer";
    protected string $failure = "Baseline không xử lý đầy đủ: order/inventory tách boundary";
    protected string $safeMechanism = "Áp dụng events, idempotent consumer để bảo vệ invariant và làm failure có evidence quan sát được.";
}
