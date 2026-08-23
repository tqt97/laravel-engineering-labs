<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\PaymentsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PaymentsRecord extends Model
{
    /** @use HasFactory<PaymentsRecordFactory> */
    use HasFactory;

    protected $table = 'payments';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
