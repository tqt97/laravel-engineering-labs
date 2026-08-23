<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabAppointmentsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabAppointmentsRecord extends Model
{
    /** @use HasFactory<LabAppointmentsRecordFactory> */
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
