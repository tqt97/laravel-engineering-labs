<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\SagaStepsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SagaStepsRecord extends Model
{
    /** @use HasFactory<SagaStepsRecordFactory> */
    use HasFactory;

    protected $table = 'saga_steps';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'result' => 'array',
        ];
    }
}
