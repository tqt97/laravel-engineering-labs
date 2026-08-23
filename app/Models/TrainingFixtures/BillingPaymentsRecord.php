<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\BillingPaymentsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class BillingPaymentsRecord extends Model
{
    /** @use HasFactory<BillingPaymentsRecordFactory> */
    use HasFactory;

    protected $table = 'billing_payments';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
