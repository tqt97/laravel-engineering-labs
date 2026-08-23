<?php

namespace App\Models\Labs;

use Database\Factories\Labs\IdempotencyRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class IdempotencyRecord extends Model
{
    /** @use HasFactory<IdempotencyRecordFactory> */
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
