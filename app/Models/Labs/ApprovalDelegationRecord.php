<?php

namespace App\Models\Labs;

use Database\Factories\Labs\ApprovalDelegationRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ApprovalDelegationRecord extends Model
{
    /** @use HasFactory<ApprovalDelegationRecordFactory> */
    use HasFactory;

    protected $table = 'lab_approval_delegations';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'active' => 'boolean',
        ];
    }
}
