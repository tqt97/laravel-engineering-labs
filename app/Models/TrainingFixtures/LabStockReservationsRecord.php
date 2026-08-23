<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabStockReservationsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabStockReservationsRecord extends Model
{
    /** @use HasFactory<LabStockReservationsRecordFactory> */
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
