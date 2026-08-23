<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabApprovalDelegationRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabApprovalDelegationRecord extends Model { use HasFactory; protected $table='lab_approval_delegation'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
