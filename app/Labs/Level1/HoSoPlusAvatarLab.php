<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class HoSoPlusAvatarLab extends AbstractRoadmapLab
{
    protected string $key = 'ho-so-plus-avatar';
    protected string $title = "Hồ sơ + avatar";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "cập nhật profile/file đồng bộ";
    protected string $problem = "cập nhật profile/file đồng bộ";
    protected string $invariant = "Invariant: Form Request, storage, transaction boundary";
    protected string $failure = "Baseline không xử lý đầy đủ: cập nhật profile/file đồng bộ";
    protected string $safeMechanism = "Áp dụng Form Request, storage, transaction boundary để bảo vệ invariant và làm failure có evidence quan sát được.";
}
