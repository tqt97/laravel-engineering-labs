<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabCartExpiryRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabCartExpiryRecord extends Model { use HasFactory; protected $table='lab_cart_expiry'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
