<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabOptimisticEditRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabOptimisticEditRecord extends Model { use HasFactory; protected $table='lab_optimistic_edit'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
