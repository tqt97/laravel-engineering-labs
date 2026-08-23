<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\EventOrdersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EventOrdersRecord extends Model
{
    /** @use HasFactory<EventOrdersRecordFactory> */
    use HasFactory;

    protected $table = 'event_orders';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
