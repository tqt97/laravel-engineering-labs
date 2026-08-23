<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\NumberedOrdersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class NumberedOrdersRecord extends Model
{
    /** @use HasFactory<NumberedOrdersRecordFactory> */
    use HasFactory;

    protected $table = 'numbered_orders';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
