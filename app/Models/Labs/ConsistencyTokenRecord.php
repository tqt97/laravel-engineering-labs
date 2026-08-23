<?php

namespace App\Models\Labs;

use Database\Factories\Labs\ConsistencyTokenRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ConsistencyTokenRecord extends Model
{
    /** @use HasFactory<ConsistencyTokenRecordFactory> */
    use HasFactory;

    protected $table = 'lab_consistency_tokens';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sticky_until' => 'datetime',
        ];
    }
}
