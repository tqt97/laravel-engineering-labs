<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EventDrivenReservationFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_event_driven_reservation';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\EventDrivenReservationFactory { return \Database\Factories\Levels\Level4\EventDrivenReservationFactory::new(); }
}
