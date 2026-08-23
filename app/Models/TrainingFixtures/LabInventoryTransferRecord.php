<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabInventoryTransferRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabInventoryTransferRecord extends Model { use HasFactory; protected $table='lab_inventory_transfer'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
