<?php

namespace App\Labs\Level1;

use App\Labs\Support\AbstractRoadmapLab;

final class ContactFormAntiSpamLab extends AbstractRoadmapLab
{
    protected string $key = 'contact-form-anti-spam';
    protected string $title = "Contact form anti-spam";
    protected string $category = "Level 1 · Foundation";
    protected string $level = 'Level 1';
    protected string $summary = "double-submit/bot";
    protected string $problem = "double-submit/bot";
    protected string $invariant = "Invariant: throttle, honeypot, idempotency";
    protected string $failure = "Baseline không xử lý đầy đủ: double-submit/bot";
    protected string $safeMechanism = "Áp dụng throttle, honeypot, idempotency để bảo vệ invariant và làm failure có evidence quan sát được.";
}
