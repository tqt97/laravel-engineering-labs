<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\BookingRoomsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class BookingRoomsRecord extends Model
{
    /** @use HasFactory<BookingRoomsRecordFactory> */
    use HasFactory;

    protected $table = 'booking_rooms';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
