<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabPaymentReconciliationRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabPaymentReconciliationRecord extends Model { use HasFactory; protected $table='lab_payment_reconciliation'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
