<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\SyncRecordsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SyncRecordsRecord extends Model
{
    /** @use HasFactory<SyncRecordsRecordFactory> */
    use HasFactory;

    protected $table = 'sync_records';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'canonical_payload' => 'array',
        ];
    }
}
