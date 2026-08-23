<?php

namespace App\Models\Labs;

use Database\Factories\Labs\WebhookInboxRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WebhookInboxRecord extends Model
{
    /** @use HasFactory<WebhookInboxRecordFactory> */
    use HasFactory;

    protected $table = 'lab_webhook_inbox';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
