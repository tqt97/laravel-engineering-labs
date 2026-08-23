<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\NumberSequencesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class NumberSequencesRecord extends Model
{
    /** @use HasFactory<NumberSequencesRecordFactory> */
    use HasFactory;

    protected $table = 'number_sequences';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
