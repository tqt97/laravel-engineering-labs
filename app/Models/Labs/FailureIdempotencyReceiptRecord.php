<?php

namespace App\Models\Labs;

use Database\Factories\Labs\FailureIdempotencyReceiptRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class FailureIdempotencyReceiptRecord extends Model
{
    /** @use HasFactory<FailureIdempotencyReceiptRecordFactory> */
    use HasFactory;

    protected $table = 'lab_idempotency_receipts';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
