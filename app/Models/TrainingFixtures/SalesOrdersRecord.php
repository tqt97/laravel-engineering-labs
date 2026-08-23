<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\SalesOrdersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SalesOrdersRecord extends Model
{
    /** @use HasFactory<SalesOrdersRecordFactory> */
    use HasFactory;

    protected $table = 'sales_orders';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
