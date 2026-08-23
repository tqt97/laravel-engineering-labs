<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabWebhookInboxRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabWebhookInboxRecord extends Model
{
    /** @use HasFactory<LabWebhookInboxRecordFactory> */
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
