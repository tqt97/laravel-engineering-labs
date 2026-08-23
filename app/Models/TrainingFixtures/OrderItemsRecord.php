<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\OrderItemsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OrderItemsRecord extends Model
{
    /** @use HasFactory<OrderItemsRecordFactory> */
    use HasFactory;

    protected $table = 'order_items';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
