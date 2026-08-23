<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabIdempotencyRecordsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabIdempotencyRecordsRecord extends Model
{
    /** @use HasFactory<LabIdempotencyRecordsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_idempotency_records';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'response_body' => 'array',
        ];
    }
}
