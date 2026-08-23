<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class AbandonedCartReminderFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_abandoned_cart_reminder';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\AbandonedCartReminderFactory { return \Database\Factories\Levels\Level2\AbandonedCartReminderFactory::new(); }
}
