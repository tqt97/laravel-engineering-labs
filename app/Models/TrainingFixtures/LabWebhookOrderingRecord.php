<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabWebhookOrderingRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabWebhookOrderingRecord extends Model { use HasFactory; protected $table='lab_webhook_ordering'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
