<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\AuditLogsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class AuditLogsRecord extends Model
{
    /** @use HasFactory<AuditLogsRecordFactory> */
    use HasFactory;

    protected $table = 'audit_logs';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
            'context' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
