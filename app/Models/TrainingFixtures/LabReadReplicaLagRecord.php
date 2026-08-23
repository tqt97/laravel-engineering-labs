<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabReadReplicaLagRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabReadReplicaLagRecord extends Model { use HasFactory; protected $table='lab_read_replica_lag'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
