<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\FeatureFlagsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class FeatureFlagsRecord extends Model
{
    /** @use HasFactory<FeatureFlagsRecordFactory> */
    use HasFactory;

    protected $table = 'feature_flags';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'rules' => 'array',
        ];
    }
}
