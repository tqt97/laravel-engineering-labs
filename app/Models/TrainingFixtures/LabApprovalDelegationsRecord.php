<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabApprovalDelegationsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabApprovalDelegationsRecord extends Model
{
    /** @use HasFactory<LabApprovalDelegationsRecordFactory> */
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
