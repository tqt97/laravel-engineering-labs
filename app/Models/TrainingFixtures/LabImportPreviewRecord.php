<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabImportPreviewRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabImportPreviewRecord extends Model { use HasFactory; protected $table='lab_import_preview'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
