<?php

namespace App\Models\Labs;

use Database\Factories\Labs\LoginSecurityEventRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LoginSecurityEventRecord extends Model
{
    /** @use HasFactory<LoginSecurityEventRecordFactory> */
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
