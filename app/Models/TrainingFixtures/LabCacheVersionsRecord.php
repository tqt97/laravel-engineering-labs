<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabCacheVersionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabCacheVersionsRecord extends Model
{
    /** @use HasFactory<LabCacheVersionsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_cache_versions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
