<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\RetainedRecordsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class RetainedRecordsRecord extends Model
{
    /** @use HasFactory<RetainedRecordsRecordFactory> */
    use HasFactory;

    protected $table = 'retained_records';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'legal_hold' => 'boolean',
            'retain_until' => 'datetime',
            'purged_at' => 'datetime',
        ];
    }
}
