<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\OrderSagasRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OrderSagasRecord extends Model
{
    /** @use HasFactory<OrderSagasRecordFactory> */
    use HasFactory;

    protected $table = 'order_sagas';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'context' => 'array',
        ];
    }
}
