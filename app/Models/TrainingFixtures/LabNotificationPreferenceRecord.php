<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabNotificationPreferenceRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabNotificationPreferenceRecord extends Model { use HasFactory; protected $table='lab_notification_preference'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
