<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\WebhookDeliveriesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WebhookDeliveriesRecord extends Model
{
    /** @use HasFactory<WebhookDeliveriesRecordFactory> */
    use HasFactory;

    protected $table = 'webhook_deliveries';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'next_attempt_at' => 'datetime',
        ];
    }
}
