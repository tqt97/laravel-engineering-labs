<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabJobCancellationRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabJobCancellationRecord extends Model { use HasFactory; protected $table='lab_job_cancellation'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
