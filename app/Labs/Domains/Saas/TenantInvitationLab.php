<?php

namespace App\Labs\Domains\Saas;

use App\Labs\Support\AbstractRoadmapLab;

final class TenantInvitationLab extends AbstractRoadmapLab
{
    protected string $key = 'tenant-invitation';
    protected string $title = "Tenant Invitation";
    protected string $category = 'Domain · Saas · Level 1';
    protected string $level = 'Domain Level 1';
    protected string $summary = "M\u1eddi user v\u00e0o workspace b\u1eb1ng token";
    protected string $problem = "M\u1eddi user v\u00e0o workspace b\u1eb1ng token";
    protected string $invariant = "Token single-use, c\u00f3 expiry v\u00e0 g\u1eafn tenant/email";
    protected string $failure = "Baseline c\u00f3 th\u1ec3 vi ph\u1ea1m invariant: Token single-use, c\u00f3 expiry v\u00e0 g\u1eafn tenant/email";
    protected string $safeMechanism = "hashed token + scoped invitation state";
}
