<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\WebhookInboxRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WebhookInboxRecord extends Model
{
    /** @use HasFactory<WebhookInboxRecordFactory> */
    use HasFactory;

    protected $table = 'webhook_inbox';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }
}
