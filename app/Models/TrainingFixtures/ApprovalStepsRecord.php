<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ApprovalStepsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ApprovalStepsRecord extends Model
{
    /** @use HasFactory<ApprovalStepsRecordFactory> */
    use HasFactory;

    protected $table = 'approval_steps';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'decided_at' => 'datetime',
        ];
    }
}
