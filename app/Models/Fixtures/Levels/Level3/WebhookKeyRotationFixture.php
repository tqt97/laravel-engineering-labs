<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WebhookKeyRotationFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_webhook_key_rotation';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\WebhookKeyRotationFactory { return \Database\Factories\Levels\Level3\WebhookKeyRotationFactory::new(); }
}
