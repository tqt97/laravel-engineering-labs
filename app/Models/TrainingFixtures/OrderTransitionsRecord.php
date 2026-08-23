<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\OrderTransitionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OrderTransitionsRecord extends Model
{
    /** @use HasFactory<OrderTransitionsRecordFactory> */
    use HasFactory;

    protected $table = 'order_transitions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
