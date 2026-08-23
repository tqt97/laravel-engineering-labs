<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabTemporaryDownloadRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabTemporaryDownloadRecord extends Model { use HasFactory; protected $table='lab_temporary_download'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
