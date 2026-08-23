<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\MediaAssetsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MediaAssetsRecord extends Model
{
    /** @use HasFactory<MediaAssetsRecordFactory> */
    use HasFactory;

    protected $table = 'media_assets';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }
}
