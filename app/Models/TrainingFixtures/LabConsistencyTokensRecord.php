<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabConsistencyTokensRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabConsistencyTokensRecord extends Model
{
    /** @use HasFactory<LabConsistencyTokensRecordFactory> */
    use HasFactory;

    protected $table = 'lab_consistency_tokens';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sticky_until' => 'datetime',
        ];
    }
}
