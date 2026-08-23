<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabEmailChangeRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabEmailChangeRecord extends Model { use HasFactory; protected $table='lab_email_change'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
