<?php

namespace App\Models\Fixtures\Domains\Healthcare;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Healthcare\PatientConsentRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class PatientConsentRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_patient_consent';
    protected $guarded = [];
    protected static function newFactory(): Factory { return PatientConsentRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
