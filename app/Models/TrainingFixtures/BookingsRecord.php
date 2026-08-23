<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\BookingsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class BookingsRecord extends Model
{
    /** @use HasFactory<BookingsRecordFactory> */
    use HasFactory;

    protected $table = 'bookings';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }
}
