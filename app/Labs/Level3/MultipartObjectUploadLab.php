<?php

namespace App\Labs\Level3;

use App\Labs\Support\AbstractRoadmapLab;

final class MultipartObjectUploadLab extends AbstractRoadmapLab
{
    protected string $key = 'multipart-object-upload';
    protected string $title = "Multipart object upload";
    protected string $category = "Level 3 · Reliability";
    protected string $level = 'Level 3';
    protected string $summary = "upload GB, retry từng part";
    protected string $problem = "upload GB, retry từng part";
    protected string $invariant = "Invariant: object storage multipart";
    protected string $failure = "Baseline không xử lý đầy đủ: upload GB, retry từng part";
    protected string $safeMechanism = "Áp dụng object storage multipart để bảo vệ invariant và làm failure có evidence quan sát được.";
}
