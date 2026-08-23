<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabCacheInvalidationRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabCacheInvalidationRecord extends Model { use HasFactory; protected $table='lab_cache_invalidation'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
