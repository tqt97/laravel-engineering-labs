<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ScheduledPublishFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_scheduled_publish';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\ScheduledPublishFactory { return \Database\Factories\Levels\Level2\ScheduledPublishFactory::new(); }
}
