<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\PlansRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PlansRecord extends Model
{
    /** @use HasFactory<PlansRecordFactory> */
    use HasFactory;

    protected $table = 'plans';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
