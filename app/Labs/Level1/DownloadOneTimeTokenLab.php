<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class DownloadOneTimeTokenLab extends AbstractRoadmapLab
{
    protected string $key = 'download-one-time-token';
    protected string $title = "Download one-time token";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "link chỉ dùng một lần";
    protected string $problem = "link chỉ dùng một lần";
    protected string $invariant = "Invariant: signed token, expiry, consume-once";
    protected string $failure = "Baseline không xử lý đầy đủ: link chỉ dùng một lần";
    protected string $safeMechanism = "Áp dụng signed token, expiry, consume-once để bảo vệ invariant và làm failure có evidence quan sát được.";
}
