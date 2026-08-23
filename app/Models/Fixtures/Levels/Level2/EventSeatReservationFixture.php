<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EventSeatReservationFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_event_seat_reservation';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\EventSeatReservationFactory { return \Database\Factories\Levels\Level2\EventSeatReservationFactory::new(); }
}
