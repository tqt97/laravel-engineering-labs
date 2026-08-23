<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ApprovalRequestsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ApprovalRequestsRecord extends Model
{
    /** @use HasFactory<ApprovalRequestsRecordFactory> */
    use HasFactory;

    protected $table = 'approval_requests';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
