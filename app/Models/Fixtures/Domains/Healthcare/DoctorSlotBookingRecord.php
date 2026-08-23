<?php

namespace App\Models\Fixtures\Domains\Healthcare;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DoctorSlotBookingRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_doctor_slot_booking';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
