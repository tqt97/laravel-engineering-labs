<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\OrdersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OrdersRecord extends Model
{
    /** @use HasFactory<OrdersRecordFactory> */
    use HasFactory;

    protected $table = 'orders';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
