<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabApiDeduplicationRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabApiDeduplicationRecord extends Model { use HasFactory; protected $table='lab_api_deduplication'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
