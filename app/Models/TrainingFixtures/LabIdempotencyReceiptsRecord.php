<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabIdempotencyReceiptsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabIdempotencyReceiptsRecord extends Model
{
    /** @use HasFactory<LabIdempotencyReceiptsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_idempotency_receipts';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
