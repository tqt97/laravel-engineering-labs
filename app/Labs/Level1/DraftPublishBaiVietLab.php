<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class DraftPublishBaiVietLab extends AbstractRoadmapLab
{
    protected string $key = 'draft-publish-bai-viet';
    protected string $title = "Draft/Publish bài viết";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "draft không public";
    protected string $problem = "draft không public";
    protected string $invariant = "Invariant: State, policy, scheduled publish";
    protected string $failure = "Baseline không xử lý đầy đủ: draft không public";
    protected string $safeMechanism = "Áp dụng State, policy, scheduled publish để bảo vệ invariant và làm failure có evidence quan sát được.";
}
