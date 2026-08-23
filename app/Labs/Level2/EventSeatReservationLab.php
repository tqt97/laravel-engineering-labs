<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class EventSeatReservationLab extends AbstractRoadmapLab
{
    protected string $key = 'event-seat-reservation';
    protected string $title = "Event seat reservation";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "giữ ghế có TTL";
    protected string $problem = "giữ ghế có TTL";
    protected string $invariant = "Invariant: reservation, unique/expiry";
    protected string $failure = "Baseline không xử lý đầy đủ: giữ ghế có TTL";
    protected string $safeMechanism = "Áp dụng reservation, unique/expiry để bảo vệ invariant và làm failure có evidence quan sát được.";
}
