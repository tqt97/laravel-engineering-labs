<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class ImageProcessingJobsLab extends AbstractRoadmapLab
{
    protected string $key = 'image-processing-jobs';
    protected string $title = "Image processing jobs";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "thumbnail nhiều size";
    protected string $problem = "thumbnail nhiều size";
    protected string $invariant = "Invariant: Pipeline, job chain, failure isolation";
    protected string $failure = "Baseline không xử lý đầy đủ: thumbnail nhiều size";
    protected string $safeMechanism = "Áp dụng Pipeline, job chain, failure isolation để bảo vệ invariant và làm failure có evidence quan sát được.";
}
