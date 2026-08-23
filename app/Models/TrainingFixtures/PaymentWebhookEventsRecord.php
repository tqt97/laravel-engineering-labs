<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\PaymentWebhookEventsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PaymentWebhookEventsRecord extends Model
{
    /** @use HasFactory<PaymentWebhookEventsRecordFactory> */
    use HasFactory;

    protected $table = 'payment_webhook_events';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }
}
