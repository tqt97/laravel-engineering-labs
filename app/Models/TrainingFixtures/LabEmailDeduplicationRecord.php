<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabEmailDeduplicationRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabEmailDeduplicationRecord extends Model { use HasFactory; protected $table='lab_email_deduplication'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
