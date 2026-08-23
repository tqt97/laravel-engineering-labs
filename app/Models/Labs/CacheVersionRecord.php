<?php

namespace App\Models\Labs;

use Database\Factories\Labs\CacheVersionRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CacheVersionRecord extends Model
{
    /** @use HasFactory<CacheVersionRecordFactory> */
    use HasFactory;

    protected $table = 'lab_cache_versions';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
