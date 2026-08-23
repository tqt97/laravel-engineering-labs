<?php

namespace App\Models\Labs;

use Database\Factories\Labs\SearchOutboxRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SearchOutboxRecord extends Model
{
    /** @use HasFactory<SearchOutboxRecordFactory> */
    use HasFactory;

    protected $table = 'lab_search_outbox';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
