<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\RenewalAttemptsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class RenewalAttemptsRecord extends Model
{
    /** @use HasFactory<RenewalAttemptsRecordFactory> */
    use HasFactory;

    protected $table = 'renewal_attempts';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
