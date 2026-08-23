<?php

namespace App\Models\Labs;

use Database\Factories\Labs\AppointmentRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class AppointmentRecord extends Model
{
    /** @use HasFactory<AppointmentRecordFactory> */
    use HasFactory;

    protected $table = 'lab_appointments';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }
}
