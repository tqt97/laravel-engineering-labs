<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class GuestCartUserCartLab extends AbstractRoadmapLab
{
    protected string $key = 'guest-cart-user-cart';
    protected string $title = "Guest cart → user cart";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "login rồi merge giỏ";
    protected string $problem = "login rồi merge giỏ";
    protected string $invariant = "Invariant: merge policy, conflict resolution";
    protected string $failure = "Baseline không xử lý đầy đủ: login rồi merge giỏ";
    protected string $safeMechanism = "Áp dụng merge policy, conflict resolution để bảo vệ invariant và làm failure có evidence quan sát được.";
}
