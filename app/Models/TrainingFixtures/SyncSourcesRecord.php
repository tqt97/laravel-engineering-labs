<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\SyncSourcesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SyncSourcesRecord extends Model
{
    /** @use HasFactory<SyncSourcesRecordFactory> */
    use HasFactory;

    protected $table = 'sync_sources';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'last_synced_at' => 'datetime',
        ];
    }
}
