<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class ExportJobPlusSignedLinkLab extends AbstractRoadmapLab
{
    protected string $key = 'export-job-plus-signed-link';
    protected string $title = "Export job + signed link";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "export lâu và download an toàn";
    protected string $problem = "export lâu và download an toàn";
    protected string $invariant = "Invariant: Queue, object storage, signed URL";
    protected string $failure = "Baseline không xử lý đầy đủ: export lâu và download an toàn";
    protected string $safeMechanism = "Áp dụng Queue, object storage, signed URL để bảo vệ invariant và làm failure có evidence quan sát được.";
}
