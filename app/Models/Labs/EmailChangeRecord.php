<?php

namespace App\Models\Labs;

use Database\Factories\Labs\EmailChangeRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EmailChangeRecord extends Model
{
    /** @use HasFactory<EmailChangeRecordFactory> */
    use HasFactory;

    protected $table = 'lab_email_changes';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
            'applied_at' => 'datetime',
        ];
    }
}
