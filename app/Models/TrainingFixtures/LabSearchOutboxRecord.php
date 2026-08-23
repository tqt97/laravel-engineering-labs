<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabSearchOutboxRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabSearchOutboxRecord extends Model
{
    /** @use HasFactory<LabSearchOutboxRecordFactory> */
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
