<?php

namespace App\Models\Fixtures\Domains\Social;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Social\ContentReportModerationRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class ContentReportModerationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_content_report_moderation';
    protected $guarded = [];
    protected static function newFactory(): Factory { return ContentReportModerationRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
