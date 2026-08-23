<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class WishlistLab extends AbstractRoadmapLab
{
    protected string $key = 'wishlist';
    protected string $title = "Wishlist";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "tránh duplicate favorite";
    protected string $problem = "tránh duplicate favorite";
    protected string $invariant = "Invariant: composite unique, toggle command";
    protected string $failure = "Baseline không xử lý đầy đủ: tránh duplicate favorite";
    protected string $safeMechanism = "Áp dụng composite unique, toggle command để bảo vệ invariant và làm failure có evidence quan sát được.";
}
