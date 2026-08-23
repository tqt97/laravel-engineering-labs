<?php

namespace App\Labs\Level2;

use App\Labs\Support\AbstractRoadmapLab;

final class ApiTokenScopesLab extends AbstractRoadmapLab
{
    protected string $key = 'api-token-scopes';
    protected string $title = "API token scopes";
    protected string $category = "Level 2 · Intermediate";
    protected string $level = 'Level 2';
    protected string $summary = "token chỉ được quyền cần thiết";
    protected string $problem = "token chỉ được quyền cần thiết";
    protected string $invariant = "Invariant: capability/policy, rotation";
    protected string $failure = "Baseline không xử lý đầy đủ: token chỉ được quyền cần thiết";
    protected string $safeMechanism = "Áp dụng capability/policy, rotation để bảo vệ invariant và làm failure có evidence quan sát được.";
}
