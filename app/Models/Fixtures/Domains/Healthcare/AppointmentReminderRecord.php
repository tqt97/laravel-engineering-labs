<?php

namespace App\Models\Fixtures\Domains\Healthcare;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class AppointmentReminderRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_appointment_reminder';
    protected $guarded = [];
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
