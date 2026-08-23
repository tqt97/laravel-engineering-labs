<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabLoginSecurityEventsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabLoginSecurityEventsRecord extends Model
{
    /** @use HasFactory<LabLoginSecurityEventsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_login_security_events';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }
}
