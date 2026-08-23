<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\InventoryReservationsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class InventoryReservationsRecord extends Model
{
    /** @use HasFactory<InventoryReservationsRecordFactory> */
    use HasFactory;

    protected $table = 'inventory_reservations';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }
}
