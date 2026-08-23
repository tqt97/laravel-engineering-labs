<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class CdnSignedUrlRotationLab extends AbstractRoadmapLab
{
    protected string $key = 'cdn-signed-url-rotation';
    protected string $title = "CDN signed URL rotation";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "key đổi nhưng link cũ còn hiệu lực";
    protected string $problem = "key đổi nhưng link cũ còn hiệu lực";
    protected string $invariant = "Invariant: key version/grace period";
    protected string $failure = "Baseline không xử lý đầy đủ: key đổi nhưng link cũ còn hiệu lực";
    protected string $safeMechanism = "Áp dụng key version/grace period để bảo vệ invariant và làm failure có evidence quan sát được.";
}
