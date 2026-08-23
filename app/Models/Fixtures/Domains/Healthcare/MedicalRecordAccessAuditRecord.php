<?php

namespace App\Models\Fixtures\Domains\Healthcare;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Healthcare\MedicalRecordAccessAuditRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class MedicalRecordAccessAuditRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_medical_record_access_audit';
    protected $guarded = [];
    protected static function newFactory(): Factory { return MedicalRecordAccessAuditRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
