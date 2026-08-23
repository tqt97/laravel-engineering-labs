<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\RetentionRunsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class RetentionRunsRecord extends Model
{
    /** @use HasFactory<RetentionRunsRecordFactory> */
    use HasFactory;

    protected $table = 'retention_runs';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
