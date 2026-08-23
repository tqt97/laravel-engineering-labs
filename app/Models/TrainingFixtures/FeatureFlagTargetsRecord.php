<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\FeatureFlagTargetsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class FeatureFlagTargetsRecord extends Model
{
    /** @use HasFactory<FeatureFlagTargetsRecordFactory> */
    use HasFactory;

    protected $table = 'feature_flag_targets';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
        ];
    }
}
