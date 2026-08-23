<?php

namespace App\Models\Labs;

use Database\Factories\Labs\StockReservationRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class StockReservationRecord extends Model
{
    /** @use HasFactory<StockReservationRecordFactory> */
    use HasFactory;

    protected $table = 'lab_stock_reservations';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'released_at' => 'datetime',
        ];
    }
}
