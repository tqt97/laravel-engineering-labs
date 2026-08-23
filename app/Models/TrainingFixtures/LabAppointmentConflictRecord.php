<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabAppointmentConflictRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabAppointmentConflictRecord extends Model { use HasFactory; protected $table='lab_appointment_conflict'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
