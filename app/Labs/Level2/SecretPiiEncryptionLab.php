<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class SecretPiiEncryptionLab extends AbstractRoadmapLab
{
    protected string $key = 'secret-pii-encryption';
    protected string $title = "Secret/PII encryption";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "key rotation";
    protected string $problem = "key rotation";
    protected string $invariant = "Invariant: encryption boundary, versioned key";
    protected string $failure = "Baseline không xử lý đầy đủ: key rotation";
    protected string $safeMechanism = "Áp dụng encryption boundary, versioned key để bảo vệ invariant và làm failure có evidence quan sát được.";
}
