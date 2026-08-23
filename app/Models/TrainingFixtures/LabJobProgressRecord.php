<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabJobProgressRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabJobProgressRecord extends Model { use HasFactory; protected $table='lab_job_progress'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
