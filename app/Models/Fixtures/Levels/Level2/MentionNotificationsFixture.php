<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MentionNotificationsFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_mention_notifications';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\MentionNotificationsFactory { return \Database\Factories\Levels\Level2\MentionNotificationsFactory::new(); }
}
