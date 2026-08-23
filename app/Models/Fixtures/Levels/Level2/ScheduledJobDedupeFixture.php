<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ScheduledJobDedupeFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_scheduled_job_dedupe';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\ScheduledJobDedupeFactory { return \Database\Factories\Levels\Level2\ScheduledJobDedupeFactory::new(); }
}
